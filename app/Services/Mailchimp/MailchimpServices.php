<?php

namespace App\Services\Mailchimp;

use App\Models\MailchimpSetting;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\FacadesDB;

class MailchimpServices
{
    protected $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function getAudiences()
    {
        $endpoint = 'audiences';

        return $this->apiService->get($endpoint);
    }

    public function addSubscriber($data = [])
    {
        $endpoint = "lists";
        return $this->apiService->post($endpoint, $data);
    }


    public function campains()
    {
        $endpoint = 'campaigns';
        return $this->apiService->get($endpoint);
    }

    public function compaignCreate($data)
    {
        $endpoint = 'campaigns';

        // Validate required fields
        if (!isset($data['audiences']) || empty($data['audiences'])) {
            throw new \Exception('At least one audience must be selected');
        }

        $campaignData = [
            'type' => $data['type'] ?? 'regular',
            'recipients' => [
                'list_id' => $data['audiences'][0]
            ],
            'settings' => [
                'subject_line' => $data['title'] ?? 'Your Subject Line',
                'preview_text' => $data['description'] ?? 'Preview Text',
                'title' => $data['title'] ?? 'Campaign Title',
                'from_name' => $data['sender_name'] ?? 'Sender Name',
                'reply_to' => $data['sender_email'] ?? '',
                'to_name' => '*|FNAME|* *|LNAME|*', // Personalization tag
                'folder_id' => '', // Optional folder ID
                'auto_footer' => false,
                'inline_css' => true,
                'auto_tweet' => false,
                'fb_comments' => false,
                'timewarp' => false,
                'template_id' => isset($data['template']) && !empty($data['template']) ? (int)$data['template'] : null
            ]
        ];

        // Remove template_id from settings if not provided
        if (empty($campaignData['settings']['template_id'])) {
            unset($campaignData['settings']['template_id']);
        }

        return $this->apiService->post($endpoint, $campaignData);
    }

    public function templates()
    {
        $endpoint = 'templates';
        return $this->apiService->get($endpoint);
    }

    public function templateDelete($id)
    {
        $endpoint = "templates/{$id}";
        return $this->apiService->delete($endpoint);
    }

    /**
     * Send a campaign immediately
     * 
     * @param string $campaignId The campaign ID to send
     * @return array API response
     */
    public function sendCampaign($campaignId)
    {
        $endpoint = "campaigns/{$campaignId}/actions/send";
        return $this->apiService->post($endpoint);
    }

    /**
     * Schedule a campaign for future sending
     * 
     * @param string $campaignId The campaign ID to schedule
     * @param string $sendTime The scheduled send time (ISO 8601 format: YYYY-MM-DDTHH:MM:SS+00:00)
     * @return array API response
     */
    public function scheduleCampaign($campaignId, $sendTime)
    {
        $endpoint = "campaigns/{$campaignId}/actions/schedule";
        $data = [
            'schedule_time' => $sendTime
        ];
        return $this->apiService->post($endpoint, $data);
    }

    /**
     * Delete a campaign
     * 
     * @param string $campaignId The campaign ID to delete
     * @return bool True if successful
     */
    public function deleteCampaign($campaignId)
    {
        $endpoint = "campaigns/{$campaignId}";
        return $this->apiService->delete($endpoint);
    }

    /**
     * Update a campaign
     * 
     * @param string $campaignId The campaign ID to update
     * @param array $data The campaign data to update
     * @return array API response
     */
    public function updateCampaign($campaignId, $data)
    {
        $endpoint = "campaigns/{$campaignId}";

        // Validate required fields
        if (!isset($data['audiences']) || empty($data['audiences'])) {
            throw new \Exception('At least one audience must be selected');
        }

        $campaignData = [
            'type' => $data['type'] ?? 'regular',
            'recipients' => [
                'list_id' => $data['audiences'][0] // Use first audience
            ],
            'settings' => [
                'subject_line' => $data['title'] ?? 'Your Subject Line',
                'preview_text' => $data['description'] ?? 'Preview Text',
                'title' => $data['title'] ?? 'Campaign Title',
                'from_name' => $data['sender_name'] ?? 'Sender Name',
                'reply_to' => $data['sender_email'] ?? '',
                'to_name' => '*|FNAME|* *|LNAME|*', // Personalization tag
                'folder_id' => '', // Optional folder ID
                'auto_footer' => false,
                'inline_css' => true,
                'auto_tweet' => false,
                'fb_comments' => false,
                'timewarp' => false,
                'template_id' => isset($data['template']) && !empty($data['template']) ? (int)$data['template'] : null
            ]
        ];

        // Remove template_id from settings if not provided
        if (empty($campaignData['settings']['template_id'])) {
            unset($campaignData['settings']['template_id']);
        }

        return $this->apiService->patch($endpoint, $campaignData);
    }

    /**
     * Get a specific campaign
     * 
     * @param string $campaignId The campaign ID to retrieve
     * @return array API response
     */
    public function getCampaign($campaignId)
    {
        $endpoint = "campaigns/{$campaignId}";
        return $this->apiService->get($endpoint);
    }

    public function settingsStore($data)
    {

        // Check if an entry exists (assuming a single settings row)
        $settingsModel = DB::table('mailchimp_settings')->first();

        $updateData = [
            'api_key' => $data['api_key'],
            'server_prefix' => $data['server_prefix'],
            'newsletter_audience' => $data['newsletter_audience'],
            'updated_at' => now(),
        ];

        if ($settingsModel) {
            // Update existing settings
            DB::table('mailchimp_settings')->where('id', $settingsModel->id)->update($updateData);
        } else {
            // Create new settings
            $updateData['created_at'] = now();
            DB::table('mailchimp_settings')->insert($updateData);
        }
    }


    public function mailchimpConfig()
    {
        $settingsModel = MailchimpSetting::first();
        return $settingsModel;
    }

    public function batchListMembers(array $members)
    {
        // Mailchimp list ID
        $settingsModel = DB::table('mailchimp_settings')->first();
        $listId = $settingsModel->newsletter_audience;
        $endpoint = "lists/{$listId}";

        $data = [
            'members' => $members,
            'update_existing' => true,
        ];
        return $this->apiService->post($endpoint, $data);
    }

    public function getContacts($id)
    {

        $endpoint = "audiences/{$id}/contacts";

        return $this->apiService->get($endpoint);
    }

    public function contactDelete($audience, $contact)
    {
        $endpoint = "audiences/{$audience}/contacts/{$contact}/actions/forget";
        return $this->apiService->post($endpoint);
    }

    public function archiveContact($audience, $contact)
    {
        $endpoint = "audiences/{$audience}/contacts/{$contact}/actions/archive";
        return $this->apiService->post($endpoint);
    }


        /**
     * Unsubscribe a member from a list
     * 
     * @param string $email The email address to unsubscribe
     * @return array API response
     */
    public function unsubscribeMember($email)
    {
        $settingsModel = DB::table('mailchimp_settings')->first();
        $listId = $settingsModel->newsletter_audience;

        // Generate subscriber hash (MD5 of lowercase email)
        $subscriberHash = md5(strtolower($email));
        
        $endpoint = "lists/{$listId}/members/{$subscriberHash}";

        try {
            // First check if member exists
            $member = $this->apiService->get($endpoint);
            
            if ($member && isset($member['status'])) {
                // Check if already unsubscribed
                if ($member['status'] === 'unsubscribed') {
                    return [
                        'status' => 'already_unsubscribed',
                        'message' => 'This email is already unsubscribed'
                    ];
                }
                
                // Update member status to unsubscribed
                $data = [
                    'status' => 'unsubscribed'
                ];
                
                $result = $this->apiService->patch($endpoint, $data);
                return [
                    'status' => 'success',
                    'message' => 'Successfully unsubscribed',
                    'data' => $result
                ];
            }
            
            throw new \Exception('Member not found in the list');
        } catch (\Exception $e) {
            // Return null if member doesn't exist or other error
            throw new \Exception('Failed to unsubscribe member: ' . $e->getMessage());
        }
    }

    /**
     * Get a member (subscriber) by their email hash
     */
    public function getMember($subscriberHash)
    {
        $settingsModel = DB::table('mailchimp_settings')->first();
        $listId = $settingsModel->newsletter_audience;

        $endpoint = "lists/{$listId}/members/{$subscriberHash}";

        try {
            return $this->apiService->get($endpoint);
        } catch (\Exception $e) {
            // Return null if not found (404)
            if (str_contains($e->getMessage(), '404')) {
                return null;
            }
            throw $e;
        }
    }

    /**
     * Add a new member (subscriber)
     */
    public function addMember(array $data)
    {
        $settingsModel = DB::table('mailchimp_settings')->first();
        $listId = $settingsModel->newsletter_audience;

        $endpoint = "lists/{$listId}/members";
        return $this->apiService->post($endpoint, $data);
    }

    /**
     * Update an existing member or re-subscribe an archived one
     */
    public function updateMember($subscriberHash, array $data)
    {
        $settingsModel = DB::table('mailchimp_settings')->first();
        $listId = $settingsModel->newsletter_audience;

        $endpoint = "lists/{$listId}/members/{$subscriberHash}";
        return $this->apiService->put($endpoint, $data);
    }

}
