<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCampusProposalRequest;
use App\Models\CampusProposal;
use App\Services\CaptchaService;
use App\Services\PhpMailerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CampusTrainingController extends Controller
{
    public function sixMonths(): View
    {
        return view('pages.campus-six-months');
    }

    public function storeProposal(
        StoreCampusProposalRequest $request,
        CaptchaService $captchaService,
        PhpMailerService $mailer,
    ): RedirectResponse {
        $validated = $request->validated();

        if (! $captchaService->verify($request->session(), (string) $validated['captcha'])) {
            return back()
                ->withErrors(['captcha' => 'Invalid or expired captcha code. Please enter the newly generated code.'])
                ->withInput($request->except('captcha'));
        }

        $proposal = new CampusProposal([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'mobile' => $validated['mobile'],
            'college' => $validated['college'],
            'current_status' => $validated['current_status'],
            'program' => $validated['course'],
            'student_count' => $validated['student_count'] ?? null,
        ]);

        $proposal->status = 'new';
        $proposal->ip_address = $request->ip();
        $proposal->user_agent = mb_substr((string) $request->userAgent(), 0, 255);
        $proposal->save();

        $mailer->sendCampusProposalNotification($proposal);

        Log::info('KtsTechAi campus proposal submitted', [
            'proposal_id' => $proposal->id,
            'program' => $proposal->program,
        ]);

        return back()->with(
            'proposal_success',
            'Thank you, '.$proposal->full_name.'! Your Six Month Live Projects proposal request (#'.$proposal->id.') has been registered.'
        );
    }
}
