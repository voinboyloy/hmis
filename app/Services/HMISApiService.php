<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class HMISApiService
{
    protected $base;
    protected $token;
    protected $timeout;
    protected $enabled;

    public function __construct()
    {
        $this->base = rtrim(config('services.hmis.api_url', env('HMIS_API_URL', 'http://localhost:5000/api/v1')), '/');
        $this->token = config('services.hmis.api_token', env('HMIS_API_TOKEN', ''));
        $this->timeout = config('services.hmis.timeout', 5);
        $this->enabled = config('services.hmis.enabled', false);
    }

    protected function client()
    {
        $client = Http::acceptJson()->timeout($this->timeout);
        if (!empty($this->token)) {
            $client = $client->withToken($this->token);
        }
        return $client->baseUrl($this->base);
    }

    protected function isEnabled()
    {
        return $this->enabled && !empty($this->base);
    }

    public function loginPatient(array $credentials)
    {
        if (!$this->isEnabled()) {
            return null;
        }

        try {
            $res = $this->client()->post('/auth/login', $credentials);
            return $res->successful() ? $res->json() : null;
        } catch (RequestException $e) {
            report($e);
            return null;
        } catch (\Exception $e) {
            // Handle connection timeouts and other exceptions
            report($e);
            return null;
        }
    }

    public function getPatient($patientId)
    {
        if (!$this->isEnabled()) {
            return null;
        }

        try {
            $res = $this->client()->get("/patients/{$patientId}");
            return $res->successful() ? $res->json() : null;
        } catch (RequestException $e) {
            report($e);
            return null;
        } catch (\Exception $e) {
            report($e);
            return null;
        }
    }

    public function getEncounters($patientId)
    {
        if (!$this->isEnabled()) {
            return [];
        }

        try {
            $res = $this->client()->get("/patients/{$patientId}/encounters");
            return $res->successful() ? $res->json() : [];
        } catch (RequestException $e) {
            report($e);
            return [];
        } catch (\Exception $e) {
            report($e);
            return [];
        }
    }

    public function getAppointments($patientId)
    {
        if (!$this->isEnabled()) {
            return [];
        }

        try {
            $res = $this->client()->get("/patients/{$patientId}/appointments");
            return $res->successful() ? $res->json() : [];
        } catch (RequestException $e) {
            report($e);
            return [];
        } catch (\Exception $e) {
            report($e);
            return [];
        }
    }
}
