<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Chat extends Model
{
    protected $fillable = [
        'user_one_id',
        'user_two_id',
        'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function userOne()
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo()
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    public function messages()
    {
        return $this->hasMany(Massages::class);
    }

    public static function getChatBetween($userOneId, $userTwoId)
    {
        $chat = self::where(function ($query) use ($userOneId, $userTwoId) {
            $query->where('user_one_id', $userOneId)
                ->where('user_two_id', $userTwoId);
        })->orWhere(function ($query) use ($userOneId, $userTwoId) {
            $query->where('user_one_id', $userTwoId)
                ->where('user_two_id', $userOneId);
        })->first();

        if (!$chat) {
            $chat = self::create([
                'user_one_id' => $userOneId,
                'user_two_id' => $userTwoId,
            ]);
        }

        return $chat;
    }


    public function getOtherUser()
    {
        return auth()->user()->id == $this->user_one_id ? $this->userTwo : $this->userOne;
    }


    public function getOtherUserLastMessageAtAttribute()
    {
        $lastMasssageAt = Carbon::parse($this->attributes['last_message_at']);
        if ($lastMasssageAt->isToday()) {
            return $lastMasssageAt->format('g:i A');
        }elseif($lastMasssageAt->isYesterday()) {
            return 'Yesterday';
        }else{
            return $lastMasssageAt->format('M d');
        }
     }


     public function isChatContainsUser($userId)
     {
        return $this->user_one_id == $userId || $this->user_two_id == $userId;
     }

}
