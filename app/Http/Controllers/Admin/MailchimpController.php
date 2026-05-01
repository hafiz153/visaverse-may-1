<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Mailchimp\MailchimpServices;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Traits\QueryTraits;
use App\Models\MailchimpSetting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;

class MailchimpController extends Controller
{
    use QueryTraits;
    public function __construct(protected MailchimpServices $mailchimpServices) {}

    public function audiences()
    {
        $username = $this->getUserName();
        $response = $this->mailchimpServices->getAudiences();
        $audiences = collect($response['audiences'] ?? []);
        return view('admin.mailchimp.audiences.index', compact('audiences', 'username'));
    }

    public function contacts($id)
    {
        $username = $this->getUserName();
        $response = $this->mailchimpServices->getContacts($id);
        $contacts = collect($response['contacts'] ?? [])->pluck('email_channel', 'id');
        return view('admin.mailchimp.audiences.contacts', compact('contacts', 'username', 'id'));
    }

    public function contactDelete($audience, $contact)
    {
        $result = $this->mailchimpServices->archiveContact($audience, $contact);
        return redirect()->back();
    }

    public function campaigns()
    {
        $username = $this->getUserName();
        $response = $this->mailchimpServices->campains();
        $campaigns = collect($response['campaigns'] ?? []);
        return view('admin.mailchimp.campaigns.index', compact('campaigns', 'username'));
    }

    public function campaignCreate(Request $request)
    {
        $username = $this->getUserName();

        try {
            $audiencesResponse = $this->mailchimpServices->getAudiences();
            $audiences = collect($audiencesResponse['audiences'] ?? []);

            $templatesResponse = $this->mailchimpServices->templates();
            $templates = collect($templatesResponse['templates'] ?? []);

            return view('admin.mailchimp.campaigns.create', compact('username', 'audiences', 'templates'));
        } catch (\Exception $e) {
            Log::error('Failed to load audiences/templates: ' . $e->getMessage());
            return redirect()->route('mailchimp.campaigns.index')->with('error', 'Failed to load campaign creation form: ' . $e->getMessage());
        }
    }

    public function campaignStore(Request $request)
    {
        $data = $request->all();

        // Log the received data for debugging
        Log::info('Campaign form data received:', $data);

        // Validate required fields
        $request->validate([
            'title' => 'required|string|max:255',
            'sender_name' => 'required|string|max:255',
            'sender_email' => 'required|email',
            'type' => 'required|string',
            'audiences' => 'required|array|min:1',
            'template' => 'required|string'
        ]);

        try {
            $result = $this->mailchimpServices->compaignCreate($data);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Campaign created successfully.',
                    'redirect' => route('mailchimp.campaigns.index')
                ]);
            }

            return redirect()->route('mailchimp.campaigns.index')->with('success', 'Campaign created successfully.');
        } catch (\Exception $e) {
            Log::error('Mailchimp campaign creation failed: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create campaign: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('mailchimp.campaigns.index')->with('error', 'Failed to create campaign: ' . $e->getMessage());
        }
    }

    public function templates()
    {
        $username = $this->getUserName();
        $response = $this->mailchimpServices->templates();
        $templates = collect($response['templates'] ?? []);
        return view('admin.mailchimp.templates.index', compact('templates', 'username'));
    }

    public function templateDelete($id)
    {
        try {
            $this->mailchimpServices->templateDelete($id);
            return redirect()->route('mailchimp.templates.index')->with('success', 'Template deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('mailchimp.templates.index')->with('error', 'Failed to delete template: ' . $e->getMessage());
        }
    }

    /**
     * Send a campaign immediately
     * 
     * Usage: POST /mailchimp/campaigns/{campaignId}/send
     * Example: POST /mailchimp/campaigns/abc123/send
     */
    public function sendCampaign(Request $request, $campaignId)
    {
        try {
            $result = $this->mailchimpServices->sendCampaign($campaignId);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Campaign sent successfully.',
                    'data' => $result
                ]);
            }

            return redirect()->route('mailchimp.campaigns.index')->with('success', 'Campaign sent successfully.');
        } catch (\Exception $e) {
            Log::error('Mailchimp campaign send failed: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send campaign: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('mailchimp.campaigns.index')->with('error', 'Failed to send campaign: ' . $e->getMessage());
        }
    }

    /**
     * Schedule a campaign for future sending
     * 
     * Usage: POST /mailchimp/campaigns/{campaignId}/schedule
     * Example: POST /mailchimp/campaigns/abc123/schedule
     * Body: { "send_time": "2024-12-25T10:00:00+00:00" }
     */
    public function scheduleCampaign(Request $request, $campaignId)
    {
        $request->validate([
            'send_time' => 'required|date|after:now'
        ]);

        try {
            $result = $this->mailchimpServices->scheduleCampaign($campaignId, $request->send_time);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Campaign scheduled successfully.',
                    'data' => $result
                ]);
            }

            return redirect()->route('mailchimp.campaigns.index')->with('success', 'Campaign scheduled successfully.');
        } catch (\Exception $e) {
            Log::error('Mailchimp campaign schedule failed: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to schedule campaign: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('mailchimp.campaigns.index')->with('error', 'Failed to schedule campaign: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing a campaign
     */
    public function campaignEdit($campaignId)
    {
        $username = $this->getUserName();

        try {
            // Get campaign details
            $campaign = $this->mailchimpServices->getCampaign($campaignId);

            // Get audiences and templates for the form
            $audiencesResponse = $this->mailchimpServices->getAudiences();
            $audiences = collect($audiencesResponse['audiences'] ?? []);

            $templatesResponse = $this->mailchimpServices->templates();
            $templates = collect($templatesResponse['templates'] ?? []);

            return view('admin.mailchimp.campaigns.edit', compact('campaign', 'audiences', 'templates', 'username'));
        } catch (\Exception $e) {
            Log::error('Failed to load campaign for editing: ' . $e->getMessage());
            return redirect()->route('mailchimp.campaigns.index')->with('error', 'Failed to load campaign for editing: ' . $e->getMessage());
        }
    }

    /**
     * Update a campaign
     */
    public function campaignUpdate(Request $request, $campaignId)
    {
        $data = $request->all();

        // Log the received data for debugging
        Log::info('Campaign update form data received:', $data);

        // Validate required fields
        $request->validate([
            'title' => 'required|string|max:255',
            'sender_name' => 'required|string|max:255',
            'sender_email' => 'required|email',
            'type' => 'required|string',
            'audiences' => 'required|array|min:1',
            'template' => 'required|string'
        ]);

        try {
            // First, get the campaign to check its status
            $campaign = $this->mailchimpServices->getCampaign($campaignId);

            // Check if campaign can be updated based on its status
            $status = $campaign['status'] ?? '';
            if (in_array($status, ['sent', 'sending', 'paused'])) {
                $errorMessage = "Cannot update campaign. Campaign status is '{$status}' and cannot be modified.";

                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 400);
                }

                return redirect()->route('mailchimp.campaigns.index')->with('error', $errorMessage);
            }

            $result = $this->mailchimpServices->updateCampaign($campaignId, $data);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Campaign updated successfully.',
                    'redirect' => route('mailchimp.campaigns.index')
                ]);
            }

            return redirect()->route('mailchimp.campaigns.index')->with('success', 'Campaign updated successfully.');
        } catch (\Exception $e) {
            Log::error('Mailchimp campaign update failed: ' . $e->getMessage());

            // Check if it's a 405 error (Method Not Allowed)
            if (strpos($e->getMessage(), '405') !== false || strpos($e->getMessage(), 'Method Not Allowed') !== false) {
                $errorMessage = 'Campaign cannot be updated. This may be due to campaign status or Mailchimp API limitations.';
            } else {
                $errorMessage = 'Failed to update campaign: ' . $e->getMessage();
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }

            return redirect()->route('mailchimp.campaigns.index')->with('error', $errorMessage);
        }
    }

    /**
     * Delete a campaign
     */
    public function campaignDelete($campaignId)
    {
        try {
            $result = $this->mailchimpServices->deleteCampaign($campaignId);

            return redirect()->route('mailchimp.campaigns.index')->with('success', 'Campaign deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Mailchimp campaign deletion failed: ' . $e->getMessage());
            return redirect()->route('mailchimp.campaigns.index')->with('error', 'Failed to delete campaign: ' . $e->getMessage());
        }
    }

    public function settings()
    {
        $username = $this->getUserName();
        $setting = MailchimpSetting::first();
        $audiencesResponse = $this->mailchimpServices->getAudiences();
        $audiences = collect($audiencesResponse['audiences'] ?? []);
        return view('admin.mailchimp.settings.create', compact('username', 'setting', 'audiences'));
    }
    public function settingsStore(Request $request)
    {
        $data = $request->all();
        $request->validate([
            'api_key' => 'required|string|max:255',
            'server_prefix' => 'required|string|max:255',

        ]);
        $result = $this->mailchimpServices->settingsStore($data);

        return redirect()->route('mailchimp.settings')->with('success', 'Settings stored successfully.');
    }

    /**
     * Process unsubscribe request (from URL parameter or form)
     */
    public function processUnsubscribe(Request $request)
    {
        $email = $request->input('email');
        
        // Encode the email for security
        $encodedEmail = base64_encode($email);

        return redirect()->route('mailchimp.unsubscribed', ['token' => $encodedEmail]);
    }

    public function unsubscribed($token)
    {
        // Decode the email parameter
        try {
            $decodedEmail = base64_decode($token);
            if ($decodedEmail === false) {
                return view('mailchimp.unsubscribe')->with('error', 'Invalid email parameter.');
            }
        } catch (\Exception $e) {
            return view('mailchimp.unsubscribe')->with('error', 'Invalid email parameter.');
        }
        
        // Validate email format
        if (!filter_var($decodedEmail, FILTER_VALIDATE_EMAIL)) {
            return view('mailchimp.unsubscribe')->with('error', 'Invalid email address.');
        }
        
        try {
            $result = $this->mailchimpServices->unsubscribeMember($decodedEmail);

            
            if ($result['status'] === 'already_unsubscribed') {
                session()->flash('already_unsubscribed', true);
                return view('mailchimp.unsubscribe');
            }
            
            session()->flash('success', 'You have been successfully unsubscribed from our mailing list.');
            return view('mailchimp.unsubscribe');
            
        } catch (\Exception $e) {
            Log::error('Mailchimp unsubscribe failed: ' . $e->getMessage());
            
            session()->flash('error', 'Failed to unsubscribe: ' . $e->getMessage());
            return view('mailchimp.unsubscribe');
        }
    }
}
