<?php

namespace app\components;

use app\Entities\User\User;
use DateTime;
use yii;
use yii\db\ActiveRecord;

/**
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 * @property string $created_ip
 * @property string $updated_ip
 * @property ?string $deleted_ip
 * @property int $created_user_id
 * @property int $updated_user_id
 * @property ?int $deleted_user_id
 *
 */
class BaseActiveRecord extends ActiveRecord
{
    private ?string $useCreatedIp = null;
    private ?int $useCreatedUserId = null;

    public function useCreatedIp(?string $ip): void
    {
        $this->useCreatedIp = $ip;
    }

    public function useCreatedUserId(?int $userId): void
    {
        $this->useCreatedUserId = $userId;
    }

    public function beforeSave($insert): bool
    {
        $now = new DateTime();
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                if (empty($this->created_at) ||
                    false === DateTime::createFromFormat('Y-m-d H:i:s', (string)$this->created_at)) {
                    $this->created_at = $now->format('Y-m-d H:i:s');
                }
                $this->created_ip = $this->getUserIP();
                $this->created_user_id = $this->getUserId();
            } else {
                $attributes = $this->getDirtyAttributes();
                if (!empty($attributes)) {
                    $this->updated_at = $now->format('Y-m-d H:i:s');
                    $this->updated_ip = $this->getUserIP();
                    $this->updated_user_id = $this->getUserIdForUpdate();
                }
            }

            return true;
        }

        return false;
    }

    protected function parentDeleteInternal(): bool|int
    {
        return parent::deleteInternal();
    }

    protected function deleteInternal(): bool
    {
        if (!$this->beforeDelete()) {
            return false;
        }
        $now = new \DateTime();
        $this->deleted_at = $now->format('Y-m-d H:i:s');
        $this->deleted_ip = $this->getUserIP();
        $this->deleted_user_id = $this->getUserId();
        $this->save(false, ['deleted_at', 'deleted_ip', 'deleted_user_id']);
        $this->afterDelete();

        return true;
    }

    protected function insertInternal($attributes = null): bool
    {
        $attributes = $this->prepareAttributes($attributes);

        return parent::insertInternal($attributes);
    }

    protected function updateInternal($attributes = null): bool|int
    {
        $attributes = $this->prepareAttributes($attributes);

        return parent::updateInternal($attributes);
    }

    public function getCreatedUser(): yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'created_user_id']);
    }

    public function getUpdatedUser(): yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'updated_user_id']);
    }

    public function getDeletedUser(): yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'deleted_user_id']);
    }

    public function getUserIP()
    {
        if ($this->useCreatedIp) {
            return $this->useCreatedIp;
        }

        if (Yii::$app instanceof yii\web\Application) {
            return !empty(Yii::$app->request->userIP) ? Yii::$app->request->userIP : '127:0:0:1'; //codeception issue
        }

        return '127:0:0:1';
    }

    public function getUserId(): int|string|null
    {
        if ($this->useCreatedUserId) {
            return $this->useCreatedUserId;
        }

        if (Yii::$app instanceof yii\web\Application) {
            return (!empty(Yii::$app->user) && !Yii::$app->user->isGuest) ? Yii::$app->user->id : 0;
        }

        return 0;
    }

    public function getUserIdForUpdate(): int|string|null
    {
        return $this->getUserId();
    }

    public function getPrepareAttributesMap(): array
    {
        return [
            'created_at',
            'created_ip',
            'created_user_id',
            'updated_at',
            'updated_ip',
            'updated_user_id',
            'deleted_at',
            'deleted_ip',
            'deleted_user_id',
        ];
    }

    protected function prepareAttributes($attributes)
    {
        if (!empty($attributes)) {
            $map = $this->getPrepareAttributesMap();

            $attributes = is_array($attributes) ? $attributes : (array)$attributes;

            foreach ($map as $attribute) {
                if (!$this->hasAttribute($attribute)) {
                    continue;
                }

                if (!in_array($attribute, $attributes)) {
                    $attributes[] = $attribute;
                }
            }
        }

        return $attributes;
    }

}
