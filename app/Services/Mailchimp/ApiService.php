<?php
namespace App\Services\Mailchimp;

use App\Models\MailchimpSetting;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
class ApiService
{
    protected $client;
    protected $apiKey;
    protected $dataCenter;

    public function __construct()
    {
        $settingsModel = MailchimpSetting::first();
        $this->apiKey = $settingsModel->api_key ?? '734f8b0a44dc2707f1b4aa4950434a02-us16';
        $this->dataCenter = $settingsModel->server_prefix ?? 'us16';
        $this->client = new Client([
            'base_uri' => "https://{$this->dataCenter}.api.mailchimp.com/3.0/",
            'auth' => ['anystring', $this->apiKey],
            'headers' => [
                'Content-Type' => 'application/json',
            ],
        ]);
    }


    public function get($endpoint, $params = [])
    {
        try {
            $response = $this->client->get($endpoint, ['query' => $params]);
            return json_decode($response->getBody(), true);
        } catch (RequestException $e) {
            throw new \Exception("Mailchimp API GET request failed: " . $e->getMessage());
        }
    }

    public function post($endpoint, $data = [])
    {
        try {
            $response = $this->client->post($endpoint, ['json' => $data]);
            return json_decode($response->getBody(), true);
        } catch (RequestException $e) {
            $response = $e->getResponse();
            if ($response) {
                $body = json_decode($response->getBody(), true);
                $errorMessage = $body['detail'] ?? $body['title'] ?? $e->getMessage();
                
                // Include field-specific errors if available
                if (isset($body['errors']) && is_array($body['errors'])) {
                    $fieldErrors = [];
                    foreach ($body['errors'] as $error) {
                        $fieldErrors[] = $error['field'] . ': ' . $error['message'];
                    }
                    $errorMessage .= ' Field errors: ' . implode(', ', $fieldErrors);
                }
                
                throw new \Exception("Mailchimp API POST request failed: " . $errorMessage);
            }
            throw new \Exception("Mailchimp API POST request failed: " . $e->getMessage());
        }
    }

    public function put($endpoint, $data = [])
    {
        try {
            $response = $this->client->put($endpoint, ['json' => $data]);
            return json_decode($response->getBody(), true);
        } catch (RequestException $e) {
            throw new \Exception("Mailchimp API PUT request failed: " . $e->getMessage());
        }
    }

    public function delete($endpoint)
    {
        try {
            $response = $this->client->delete($endpoint);
            return $response->getStatusCode() === 204;
        } catch (RequestException $e) {
            throw new \Exception("Mailchimp API DELETE request failed: " . $e->getMessage());
        }
    }

    public function patch($endpoint, $data = [])
    {
        try {
            $response = $this->client->patch($endpoint, ['json' => $data]);
            return json_decode($response->getBody(), true);
        } catch (RequestException $e) {
            $response = $e->getResponse();
            if ($response) {
                $body = json_decode($response->getBody(), true);
                $errorMessage = $body['detail'] ?? $body['title'] ?? $e->getMessage();
                
                // Include field-specific errors if available
                if (isset($body['errors']) && is_array($body['errors'])) {
                    $fieldErrors = [];
                    foreach ($body['errors'] as $error) {
                        $fieldErrors[] = $error['field'] . ': ' . $error['message'];
                    }
                    $errorMessage .= ' Field errors: ' . implode(', ', $fieldErrors);
                }
                
                throw new \Exception("Mailchimp API PATCH request failed: " . $errorMessage);
            }
            throw new \Exception("Mailchimp API PATCH request failed: " . $e->getMessage());
        }
    }

}