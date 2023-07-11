<?php

namespace Module\Recruitment\Jobs;

use App\Services\Gchat\GchatService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Module\Recruitment\Repositories\CandidateRepository;

class CreateChannelRecruitmentJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    protected $candidateId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($candidateId)
    {
        $this->onQueue(config('queue.names.gchat'));
        $this->candidateId = $candidateId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $candidateRepository = resolve(CandidateRepository::class);
        $candidate           = $candidateRepository->getCandidateInfo($this->candidateId);
        if (empty($candidate)) {
            Log::error('Không tạo được channel chat cho ứng viên do không tìm thấy ứng viên ' . $this->candidateId);

            return;
        }
        $responseSyncUserToGchat = GchatService::syncUserToGchat($candidate['user_id'], $candidate['name'], $candidate['phone'], $candidate['email'])->json();
        if (!$responseSyncUserToGchat['success']) {
            Log::error('Không đồng bộ được user sang gchat: ' . $this->candidateId . ($response['message'] ?? ''));

            return;
        }

        $response = GchatService::createChannelChatRecruitment($candidate['user_id'])->json();
        if (!$response['success'] || empty($response['data']['channel_id'])) {
            Log::error('Không tạo được channel chat cho ứng viên: ' . $this->candidateId . ($response['message'] ?? ''));

            return;
        }

        GchatService::sendMessageToChannel($response['data']['channel_id'], __('gchat.message.apply', ['job' => $candidate['job_name']]));
        $updatedCandidate = $candidateRepository->update($candidate['id'], ['gchat_channel_id' => $response['data']['channel_id']]);
        if (empty($updatedCandidate)) {
            Log::error("Không lưu được channel chat {$response['data']['channel_id']}  cho ứng viên {$candidate['id']}");
        }
        Log::info('Tạo chat thành công ' . $response['data']['channel_id']);
    }
}
