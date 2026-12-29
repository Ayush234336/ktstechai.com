<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationRequest;
use App\Models\ProjectConsultation;
use App\Services\CaptchaService;
use App\Services\PhpMailerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class ConsultationController extends Controller
{
    /**
     * Validate and store a new project consultation request securely.
     */
    public function store(
        StoreConsultationRequest $request,
        CaptchaService $captchaService,
        PhpMailerService $mailer
    ): JsonResponse {
        if (! $captchaService->verify($request->session(), (string) $request->input('captcha'))) {
            return response()->json([
                'status' => 'error',
                'message' => 'The captcha code did not match. Please try again.',
                'errors' => [
                    'captcha' => ['Invalid or expired captcha code. Please re-enter the characters shown.'],
                ],
                'refresh_captcha' => true,
            ], 422);
        }

        $validated = $request->safe()->only([
            'full_name',
            'email',
            'mobile',
            'organization',
            'project_type',
            'project_details',
            'estimated_timeline',
            'budget_range',
        ]);

        $consultation = new ProjectConsultation($validated);
        $consultation->status = 'new';
        $consultation->ip_address = $request->ip();
        $consultation->user_agent = mb_substr((string) $request->userAgent(), 0, 500);
        $consultation->save();

        $mailSent = $mailer->sendConsultationNotification($consultation);

        Log::info('KtsTechAi project consultation stored', [
            'consultation_id' => $consultation->id,
            'project_type' => $consultation->project_type,
            'mail_sent' => $mailSent,
        ]);

        return response()->json([
            'status' => 'ok',
            'message' => 'Thank you! Your project consultation request has been received. Our engineering team will connect with you shortly.',
            'id' => $consultation->id,
        ], 201);
    }
}
