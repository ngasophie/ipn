<?php

namespace App\Support\Traits;

use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

trait EncryptsAttributes
{
    public function attributesToArray()
    {
        $attributes = parent::attributesToArray();
        foreach ($this->getEncrypts() as $key) {
            if (array_key_exists($key, $attributes) && !empty($attributes[$key])) {
                $attributes[$key] = Crypt::decryptString($attributes[$key]);
            }
        }

        $encryptAttributes = $this->getEncryptsWithKey();
        foreach ($encryptAttributes as $key => $value) {
            if (array_key_exists($key, $attributes) && array_key_exists($value, $attributes) && !empty($attributes[$key])) {
                $customKey        = substr(base64_decode(config('app.key')), 0, 32 - strlen($attributes[$value])) . $attributes[$value];
                $newEncrypt       = new Encrypter($customKey, config('app.cipher'));
                try {
                    $attributes[$key] = $newEncrypt->decryptString($attributes[$key]);
                } catch (\Exception $e) {
                    Log::error($e);
                }
            }
        }

        foreach ($this->getStorageUrls() as $key) {
            if (array_key_exists($key, $attributes)) {
                $attributes[$key] = get_full_url($attributes[$key]);
            }
        }

        return $attributes;
    }

    public function getAttributeValue($key)
    {
        $value = $this->attributes[$key];
        if (in_array($key, $this->getEncrypts()) && !empty($value)) {
            $value = Crypt::decryptString($value);
        } elseif (in_array($key, array_keys($this->getEncryptsWithKey())) && !empty($value)) {
            $encryptAttributes = $this->getEncryptsWithKey();
            $customKey         = substr(base64_decode(config('app.key')), 0, 32 - strlen($this->attributes[$encryptAttributes[$key]])) . $this->attributes[$encryptAttributes[$key]];
            $newEncrypt        = new Encrypter($customKey, config('app.cipher'));
            $value             = $newEncrypt->decryptString($value);
        }

        if (in_array($key, $this->getStorageUrls())) {
            $value = get_full_url($value);
        }

        return $value;
    }

    public function setAttribute($key, $value)
    {
        $newValue = $value;
        if (in_array($key, $this->getStorageUrls())) {
            $newValue = set_path_url($value);
        }

        if (in_array($key, $this->getEncrypts())) {
            $tmpValue = is_array($newValue) ? json_encode($newValue) : $newValue;
            $newValue = Crypt::encryptString($tmpValue);
        } elseif (in_array($key, array_keys($this->getEncryptsWithKey()))) {
            $encryptAttributes = $this->getEncryptsWithKey();
            $customKey         = substr(base64_decode(config('app.key')), 0, 32 - strlen($this->attributes[$encryptAttributes[$key]])) . $this->attributes[$encryptAttributes[$key]];
            $newEncrypt        = new Encrypter($customKey, config('app.cipher'));
            $tmpValue          = is_array($newValue) ? json_encode($newValue) : $newValue;
            $newValue          = $newEncrypt->encryptString($tmpValue);
        }

        parent::setAttribute($key, $newValue);

        return $this;
    }

    protected function getEncrypts()
    {
        return property_exists($this, 'encrypts') ? $this->encrypts : [];
    }

    protected function getStorageUrls()
    {
        return property_exists($this, 'storage_urls') ? $this->storage_urls : [];
    }

    protected function getEncryptsWithKey()
    {
        return property_exists($this, 'encrypts_with_key') ? $this->encrypts_with_key : [];
    }
}
