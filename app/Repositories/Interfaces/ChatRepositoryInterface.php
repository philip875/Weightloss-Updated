<?php
namespace App\Repositories\Interfaces;

interface ChatRepositoryInterface
{
    public function sendMessage(array $data);
    public function getChatHistory($senderId, $receiverId, $senderType, $receiverType);
}
