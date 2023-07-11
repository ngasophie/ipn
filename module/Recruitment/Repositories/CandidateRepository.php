<?php

namespace Module\Recruitment\Repositories;

use App\Repositories\Base\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Auth;
use Module\Recruitment\Models\Candidate;

class CandidateRepository extends BaseRepository
{
    // Allowed eager load relationships options from input.
    public const ALLOWED_EAGER_LOAD_OPTIONS = [
        'user',
        'userProfile',
        'job',
        'appointments',
        'tagsId',
        'tags',
        'onboardTasks',
        'logs',
    ];

    public function getModelClass()
    {
        return Candidate::class;
    }

    public function findActiveCandidateByUserId($userId)
    {
        return $this->_model->select(['*'])
            ->where('user_id', $userId)
            ->whereIn('status', Candidate::LIST_ACTIVE_STATUSES)
            ->first();
    }

    public function getCurrentCandidateByUserId(int $userId)
    {
        return $this->_model->select(['*'])
            ->where('user_id', $userId)
            ->orderBy('id', 'desc')
            ->first();
    }

    protected function prepareInput(array $input = []): array
    {
        $table = $this->_model->getTable();

        // Chuẩn bị danh sách các column cần lấy
        $input['columns'] = \Arr::wrap($input['columns'] ?? ["$table.*"]);

        // Sắp xếp theo column được chỉ định hoặc theo column "created_at" nếu không có column được chỉ định
        $input['sort_by'] = $table . '.' . ($input['sort_by'] ?? 'id');
        $input['sort']    = $input['sort'] ?? 'desc';

        if (!empty($input['email_or_phone'])) {
            $input['email_or_phone'] = trim($input['email_or_phone']);

            if (is_numeric($input['email_or_phone'])) {
                $input['phone'] = $input['email_or_phone'];
            } else {
                $input['email'] = $input['email_or_phone'];
            }

            unset($input['email_or_phone']);
        }

        $whereInColumns = [
            'id',
            'status',
            'user_id',
            'ekyc_id',
            'regions',
            'provinces',
            'districts',
            'stations',
            'appointment_type',
            'job_id',
            'departments',
            'positions',
            'source',
            'channel',
            'tags',
            'created_by',
            'gchat_channel_id',
            'master_profile_id',
            'tags',
        ];

        // convert non-array value to array
        foreach ($whereInColumns as $column) {
            if (!empty($input[$column])) {
                $input[$column] = \Arr::wrap($input[$column]);
            }
        }

        $input['stations'] = array_merge(
            \Arr::wrap($input['station_id'] ?? []),
            \Arr::wrap($input['appointment_station'] ?? []),
            \Arr::wrap($input['stations'] ?? [])
        );
        unset($input['station_id'], $input['appointment_station']);

        if (!empty($input['with'])) {
            $input['with'] = \Arr::wrap($input['with']);
        }

        return $input;
    }

    protected function hasJoin(Builder $query, string $table): bool
    {
        /** @var JoinClause $join */
        $hadJoin = array_filter($query->getQuery()->joins ?? [], fn ($join) => $join->table == $table);

        return !empty($hadJoin);
    }

    /**
     * Apply user filter to the query.
     */
    protected function applyCandidateUserFilter(Builder $query, array $input): Builder
    {
        $table     = $this->_model->getTable();
        $joinTable = 'users';

        if (!$this->hasJoin($query, $joinTable)) {
            $query->join($joinTable, "$joinTable.id", "$table.user_id");
        }

        if (!empty($input['user_id'])) {
            $query->whereIn("{$joinTable}.id", $input['user_id']);
        }

        if (!empty($input['phone'])) {
            $query->where("$joinTable.phone", $input['phone']);
        }

        if (!empty($input['device_id'])) {
            $query->where("$joinTable.device_id", $input['device_id']);
        }

        return $query;
    }

    /**
     * Apply user profile filter to the query.
     */
    protected function applyEmailFilter(Builder $query, array $input): Builder
    {
        $table = $this->_model->getTable();

        $joinTable = 'user_profiles';

        if (!$this->hasJoin($query, $joinTable)) {
            $query->join($joinTable, "$joinTable.user_id", "$table.user_id");
        }

        $query->where("$joinTable.email", $input['email']);

        return $query;
    }

    /**
     * Apply appointment filter to the query.
     */
    protected function applyAppointmentFilter(Builder $query, array $input): Builder
    {
        $table = $this->_model->getTable();

        $joinTable = 'candidate_appointments';

        $query->whereExists(function ($query) use ($table, $joinTable, $input) {
            $query
                ->select("$joinTable.id")
                ->from($joinTable)
                ->whereColumn("$joinTable.candidate_id", "$table.id");

            if (!empty($input['appointment_type'])) {
                $query->whereIn("$joinTable.type", $input['appointment_type']);
            }

            if (!empty($input['appointment_date']) && is_string($input['appointment_date'])) {
                $query->whereDate("$joinTable.appointment_time", $input['appointment_date']);
            }

            if (!empty($input['appointment_date']) && is_array($input['appointment_date'])) {
                $query->where(function ($query) use ($joinTable, $input) {
                    $query
                        ->whereDate("$joinTable.appointment_time", '>=', $input['appointment_date'][0])
                        ->whereDate("$joinTable.appointment_time", '<=', $input['appointment_date'][1]);
                });
            }

            if (!empty($input['stations'])) {
                $query->whereIn("$joinTable.station_id", $input['stations']);
            }
        });

        return $query;
    }

    /**
     * Apply job config filter to the query.
     */
    protected function applyPositionFilter(Builder $query, array $input): Builder
    {
        $table = $this->_model->getTable();

        $joinTable = 'job_configs';

        $query->whereExists(function ($query) use ($table, $joinTable, $input) {
            $query
                ->select("$joinTable.id")
                ->from($joinTable)
                ->whereColumn("$joinTable.job_id", "$table.job_id")
                ->where("$joinTable.type", 'position')
                ->where("$joinTable.object_type", 'position')
                ->whereIn("$joinTable.object_id", $input['positions'])
                ->whereNull('deleted_at');
        });

        return $query;
    }

    /**
     * Apply tags filter to the query.
     */
    protected function applyTagConfigFilter(Builder $query, array $input): Builder
    {
        $table = $this->_model->getTable();

        $joinTable = 'candidate_tags';

        $query->whereExists(function ($query) use ($table, $joinTable, $input) {
            /* @var Builder $query */
            $query
                ->select("$joinTable.id")
                ->from($joinTable)
                ->whereColumn("$joinTable.candidate_id", "$table.id")
                ->whereIn("$joinTable.tag_id", $input['tags'])
                ->whereNull('deleted_at');
        });

        return $query;
    }

    /**
     * @return Builder|Collection<Candidate>|LengthAwarePaginator<Candidate>
     */
    public function getCandidates(array $input = [], bool $returnBuilder = false)
    {
        $table = $this->_model->getTable();

        $input = $this->prepareInput($input);

        // Initialize query builder
        $query = $this->_model->newQuery()
            ->distinct()
            ->select($input['columns']);

        // Eager load relationships
        if (!empty($input['with'])) {
            $query->with($input['with']);
        }

        // Apply filtering conditions
        if (!empty($input['id'])) {
            $query->whereIn("{$table}.id", $input['id']);
        }

        if (!empty($input['status'])) {
            $query->whereIn("{$table}.status", $input['status']);
        }

        if (!empty($input['name'])) {
            //$query->whereFullText("{$table}.name", $input['name']);
            $query->where("{$table}.name", 'like', "{$input['name']}%");
        }

        if (!empty(\Arr::flatten(\Arr::only($input, ['user_id', 'phone', 'device_id'])))) {
            $query = $this->applyCandidateUserFilter($query, $input);
        }

        if (!empty($input['email'])) {
            $query = $this->applyEmailFilter($query, $input);
        }

        if (!empty($input['ekyc_id'])) {
            $query->whereIn("{$table}.ekyc_id", $input['ekyc_id']);
        }

        if (!empty($input['districts'])) {
            $query->whereIn("{$table}.district_register_id", $input['districts']);
        } elseif (!empty($input['provinces'])) {
            $query->whereIn("{$table}.province_register_id", $input['provinces']);
        }

        if (!empty(\Arr::flatten(\Arr::only($input, ['appointment_type', 'appointment_date', 'stations'])))) {
            $query = $this->applyAppointmentFilter($query, $input);
        }

        if (!empty($input['job_id'])) {
            $query->whereIn("{$table}.job_id", \Arr::wrap($input['job_id']));
        }

        if (!empty($input['positions'])) {
            $query = $this->applyPositionFilter($query, $input);
        }

        if (!empty($input['apply_date']) && is_string($input['apply_date'])) {
            $query->whereDate("$table.apply_date", $input['apply_date']);
        }

        if (!empty($input['apply_date']) && is_array($input['apply_date'])) {
            $query->where(function ($query) use ($table, $input) {
                $query
                    ->whereDate("$table.apply_date", '>=', $input['apply_date'][0])
                    ->whereDate("$table.apply_date", '<=', $input['apply_date'][1]);
            });
        }

        if (!empty($input['created_at']) && is_string($input['created_at'])) {
            $query->whereDate("$table.created_at", $input['created_at']);
        }

        if (!empty($input['created_at']) && is_array($input['created_at'])) {
            $query->where(function ($query) use ($table, $input) {
                $query
                    ->whereDate("$table.created_at", '>=', $input['created_at'][0])
                    ->whereDate("$table.created_at", '<=', $input['created_at'][1]);
            });
        }

        if (!empty($input['created_by'])) {
            $query->whereIn("{$table}.created_by", $input['created_by']);
        }

        if (!empty($input['updated_at']) && is_string($input['updated_at'])) {
            $query->whereDate("$table.updated_at", $input['updated_at']);
        }

        if (!empty($input['updated_at']) && is_array($input['updated_at'])) {
            $query->where(function ($query) use ($table, $input) {
                $query
                    ->whereDate("$table.updated_at", '>=', $input['updated_at'][0])
                    ->whereDate("$table.updated_at", '<=', $input['updated_at'][1]);
            });
        }

        if (!empty($input['source'])) {
            $query->whereIn("{$table}.source", $input['source']);
        }

        if (!empty($input['channel'])) {
            $query->whereIn("{$table}.channel", $input['channel']);
        }

        if (!empty($input['gchat_channel_id'])) {
            $query->whereIn("{$table}.gchat_channel_id", \Arr::wrap($input['gchat_channel_id']));
        }

        if (!empty($input['master_profile_id'])) {
            $query->whereIn("{$table}.master_profile_id", \Arr::wrap($input['master_profile_id']));
        }

        if (!empty($input['tags'])) {
            $query = $this->applyTagConfigFilter($query, $input);
        }

        // Apply sorting and pagination
        $query->orderBy($input['sort_by'], $input['sort']);

        // Return query builder or execute the query and return results
        if ($returnBuilder) {
            return $query;
        }

        //        dd($query->toSql(), $query->getBindings());

        if (!empty($input['per_page'])) {
            return $query->paginate($input['per_page'], page: $input['page'] ?? null);
        } else {
            return $query->get();
        }
    }

    public function countCandidatesByStatus(array $input)
    {
        $table = $this->_model->getTable();

        $query = $this->getCandidates($input, returnBuilder: true)
            ->select("$table.status")
            ->selectRaw('count(distinct candidates.id) as aggregate')
            ->groupBy("$table.status");

        return $query->get()->mapWithKeys(fn ($item) => [$item->status => $item->aggregate]);
    }

    public function getCandidateDetail($candidate, array $input = [])
    {
        // Default eager load relationships option.
        $input['with'] = $input['with'] ?? ['user', 'job', 'appointments', 'tagsId', 'onboardTasks', 'logs'];

        if (in_array('tags', $input['with'])) {
            unset($input['with']['tagsId']);
        }

        if (in_array('tagsId', $input['with'])) {
            unset($input['with']['tagsId']);
            $input['with'][] = 'tagsId:tag_id,candidate_id';
        }

        if (!$candidate instanceof Candidate) {
            return $this->_model->with($input['with'])->find($candidate);
        } else {
            return $candidate->fresh($input['with']);
        }
    }

    public function getCandidateById($candidateId)
    {
        return $this->_model->find($candidateId);
    }

    public function findOneOrFail(int|string $id, array $columns = ['*'])
    {
        return $this->_model->select($columns)->findOrFail($id);
    }

    public function getCandidateInfo($candidateId)
    {
        return $this->_model->select(['candidates.*', 'jobs.name as job_name', 'users.phone', 'user_profiles.email'])
            ->join('users', 'users.id', 'candidates.user_id')
            ->leftJoin('user_profiles', 'user_profiles.user_id', 'candidates.user_id')
            ->join('jobs', 'candidates.job_id', 'jobs.id')
            ->where('candidates.id', $candidateId)
            ->first();
    }

    public function getCandidate($input)
    {
        if (!isset($input['where'])) {
            return null;
        }
        $select = [
            'name',
            'status',
            'apply_date',
            'reject_reason',
            'source',
            'channel',
            'created_by',
            'updated_by',
        ];
        $query = $this->_model->newQuery()->where($input['where'])->select($select);
        if (isset($input['select'])) {
            $query->select($input['select']);
        }

        if (isset($input['with'])) {
            $query->with($input['with']);
        }

        return $query->get();
    }

    public function saveCandidate($candidate)
    {
        $candidate->updated_by = Auth::id();
        if ($candidate->save()) {
            return true;
        }

        return false;
    }

    public function createCandidate($data)
    {
        $candidate             = new $this->_model;
        if ($candidate->fill($data)->save()) {
            return $candidate->fresh();
        }

        return false;
    }

    public function getCandidateActiveOfUser($userId)
    {
        return $this->_model->where('status', '<>', 'rejected')->where('user_id', $userId)->first();
    }
}
