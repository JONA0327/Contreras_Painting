<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Mail\NewLeadNotification;
use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LeadController extends Controller
{
    public function store(StoreLeadRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        $storedPhotos = [];
        if ($request->hasFile('photos')) {
            $folder = 'leads/'.now()->format('Y/m');
            foreach ($request->file('photos') as $photo) {
                $storedPhotos[] = $photo->store($folder, 'public');
            }
        }

        $lead = Lead::create([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'zip_code' => $validated['zip_code'],
            'service_type' => $validated['service_type'],
            'project_details' => $validated['project_details'],
            'photos' => $storedPhotos ?: null,
            'source_page' => $validated['source_page'] ?? $request->headers->get('referer'),
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 512),
            'status' => 'new',
        ]);

        // Send immediate owner email notification
        $recipient = config('site.lead_notification_email');
        if ($recipient) {
            try {
                Mail::to($recipient)->send(new NewLeadNotification($lead));
            } catch (\Throwable $e) {
                Log::error('Failed to send NewLeadNotification email', [
                    'lead_id' => $lead->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Optional webhook / SMS automation trigger (e.g., Zapier, Make, Twilio Studio)
        $webhookUrl = config('site.lead_webhook_url');
        if ($webhookUrl) {
            try {
                Http::timeout(5)->post($webhookUrl, [
                    'event' => 'lead.created',
                    'lead_id' => $lead->id,
                    'full_name' => $lead->full_name,
                    'phone' => $lead->phone,
                    'email' => $lead->email,
                    'zip_code' => $lead->zip_code,
                    'service_type' => $lead->service_type,
                    'project_details' => $lead->project_details,
                    'photo_count' => count($storedPhotos),
                    'source_page' => $lead->source_page,
                    'created_at' => $lead->created_at?->toIso8601String(),
                ]);
            } catch (\Throwable $e) {
                Log::warning('Optional lead webhook failed', [
                    'lead_id' => $lead->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $successMessage = 'Thank you, '.$lead->full_name.'! We received your free estimate request and will contact you shortly. Need an immediate answer? Call or text (210) 980-8638.';

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => $successMessage,
                'lead_id' => $lead->id,
            ], 201);
        }

        return back()->with('quote_success', $successMessage);
    }
}
