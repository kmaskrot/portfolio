<?php

namespace App\Http\Controllers;

use App\Mail\NewMessageMail;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ApiController
{
    public function sendMessage(Request $request): JsonResponse
    {

        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'phone' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'message' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $message = Message::make();
        $message->email = $request->email;
        $message->message = $request->message;
        $message->name = $request->name;
        $message->phone = $request->phone;
        $message->save();

        Mail::to(config('mail.from.address'))->send(new NewMessageMail($message));
        return response()->json([
            'message' => __('Merci pour votre temps, votre message a été envoyé avec succès. Je vous réponds dès que possible !'),
        ]);
    }

}
