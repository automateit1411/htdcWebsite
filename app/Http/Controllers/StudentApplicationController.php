<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Setting;
use App\Jobs\ProcessApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\ExternalApiService;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\DB;

class StudentApplicationController extends Controller
{
    protected $apiService;

    public function __construct(ExternalApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function create()
    {
        $setting = Setting::first();
        if ($setting && !$setting->student_application_active) {
            return redirect()->route('home')->with('error', __('website.student_application_disabled'));
        }
        $options = [
            'programs' => $this->apiService->getPrograms() ?: [],
            'admissionSessions' => $this->apiService->getAdmissionSessions() ?: [],
            'allSessions' => $this->apiService->getAllSessions() ?: [],
            'groups' => [],
            'occupations' => $this->apiService->getOccupations() ?: [],
            'qualifications' => $this->apiService->getQualifications() ?: [],
            'districts' => $this->apiService->getDistricts() ?: [],
            'boards' => $this->apiService->getBoards() ?: [],
            'constants' => $this->apiService->getConstants() ?: [],
            'apiBaseUrl' => rtrim(config('services.external_api.base_url'), '/'),
        ];

        return view('applications.create', compact('options'));
    }

    public function store(Request $request)
    {
        // Strong server-side validation
        $validated = $request->validate([
            'sNameEnglish' => 'required|string|max:255',
            'sNameBangla' => 'required|string|max:255',
            'program' => 'required|string|max:255',
            'session' => 'required|string|max:255',
            'group' => 'required|string|max:255',
            'sMobileNo' => 'required|string|max:20',
            'bloodGroup' => 'nullable|string|max:20',
            'religion' => 'nullable|string|max:50',
            'gender' => 'nullable|string|max:20',
            'dob' => 'nullable|date',
            'bitId' => 'nullable|numeric',
            'nid' => 'nullable|numeric',
            'nationality' => 'nullable|string|max:50',
            'maritalStatus' => 'nullable|string|max:20',
            'sPicture' => 'nullable|image|max:2048',
            // Father
            'fName' => 'nullable|string|max:255',
            'fNid' => 'nullable|numeric',
            'fQualification' => 'nullable|string|max:255',
            'fOccupation' => 'nullable|string|max:255',
            'fMonthlyIncome' => 'nullable|numeric',
            'fMobileNo' => 'nullable|string|max:20',
            // Mother
            'mName' => 'nullable|string|max:255',
            'mNid' => 'nullable|numeric',
            'mQualification' => 'nullable|string|max:255',
            'mOccupation' => 'nullable|string|max:255',
            'mMonthlyIncome' => 'nullable|numeric',
            'mMobileNo' => 'nullable|string|max:20',
            // Guardian
            'gName' => 'nullable|string|max:255',
            'gNid' => 'nullable|numeric',
            'gRelation' => 'nullable|string|max:100',
            'gMobileNo' => 'nullable|string|max:20',
            'gEmail' => 'nullable|email|max:255',
            'gAddress' => 'nullable|string',
            // Reference
            'refName' => 'nullable|string|max:255',
            'refNid' => 'nullable|numeric',
            'refRelation' => 'nullable|string|max:100',
            'refMobileNo' => 'nullable|string|max:20',
            'refEmail' => 'nullable|email|max:255',
            'refAddress' => 'nullable|string',
            // Permanent Address
            'permanentAddressVil' => 'nullable|string|max:255',
            'permanentAddressPO' => 'nullable|string|max:255',
            'permanentAddressPS' => 'nullable|string|max:255',
            'permanentAddressDist' => 'nullable|string|max:255',
            // Present Address
            'presentAddressVil' => 'nullable|string|max:255',
            'presentAddressPO' => 'nullable|string|max:255',
            'presentAddressPS' => 'nullable|string|max:255',
            'presentAddressDist' => 'nullable|string|max:255',
            // SSC
            'examName1' => 'nullable|string|max:255',
            'rollNo1' => 'nullable|string|max:50',
            'regNo1' => 'nullable|string|max:50',
            'sessionExam1' => 'nullable|string|max:50',
            'gpa1' => 'nullable|numeric',
            'passingYear1' => 'nullable|string|max:10',
            'Board1' => 'nullable|string|max:50',
            // HSC
            'examName2' => 'nullable|string|max:255',
            'rollNo2' => 'nullable|string|max:50',
            'regNo2' => 'nullable|string|max:50',
            'sessionExam2' => 'nullable|string|max:50',
            'gpa2' => 'nullable|numeric',
            'passingYear2' => 'nullable|string|max:10',
            'Board2' => 'nullable|string|max:50',
            // Subjects
            'compulsory1' => 'nullable|string|max:255',
            'compulsory2' => 'nullable|string|max:255',
            'compulsory3' => 'nullable|string|max:255',
            'elective1' => 'nullable|string|max:255',
            'elective2' => 'nullable|string|max:255',
            'elective3' => 'nullable|string|max:255',
            'optional' => 'nullable|string|max:255',
            // Extra
            'hobby' => 'nullable|string|max:255',
            'extracurriculam' => 'nullable|string|max:255',
        ]);

        // Handle file upload - save permanently
        if ($request->hasFile('sPicture')) {
            $file = $request->file('sPicture');
            $extension = $file->getClientOriginalExtension();
            $fileName = 'student_' . time() . '_' . uniqid() . '.' . $extension;
            $file->storeAs('public/students', $fileName);
            $validated['sPicture'] = '/storage/students/' . $fileName;
        }

        // Look up session name from API to extract year suffix for pinCode
        $sessionName = $validated['session'] ?? '';
        $admissionSessions = $this->apiService->getAdmissionSessions();
        if (is_array($admissionSessions)) {
            foreach ($admissionSessions as $s) {
                if (is_array($s)) {
                    $sId = $s['id'] ?? $s['session_id'] ?? null;
                    if ($sId == $validated['session']) {
                        $sessionName = $s['session'] ?? $s['name'] ?? (string)$sId;
                        break;
                    }
                }
            }
        }

        // Generate unique pinCode using DB transaction lock
        $sessionId = $validated['session'] ?? null;
        $pinCode = DB::transaction(function () use ($sessionName, $sessionId) {
            return $this->generatePinCode($sessionName, $sessionId);
        });
        $validated['pinCode'] = $pinCode;

        // Save application synchronously
        $application = Application::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Application submitted successfully!',
                'pinCode' => $pinCode,
                'application_id' => $application->id,
            ]);
        }

        return redirect()->route('applications.show', $application->id);
    }

    public function show(Application $application)
    {
        $groupsData = $this->apiService->getGroups($application->program);
        if (!is_array($groupsData) || isset($groupsData['error'])) {
            $groupsData = [];
        }

        $subjectsData = $this->apiService->getHscCourses($application->program, $application->group);
        if (!is_array($subjectsData) || isset($subjectsData['error'])) {
            $subjectsData = [];
        }

        $options = [
            'programs' => $this->apiService->getPrograms() ?: [],
            'admissionSessions' => $this->apiService->getAdmissionSessions() ?: [],
            'allSessions' => $this->apiService->getAllSessions() ?: [],
            'groups' => $groupsData,
            'occupations' => $this->apiService->getOccupations() ?: [],
            'qualifications' => $this->apiService->getQualifications() ?: [],
            'districts' => $this->apiService->getDistricts() ?: [],
            'boards' => $this->apiService->getBoards() ?: [],
            'subjects' => $subjectsData,
        ];

        return view('applications.show', compact('application', 'options'));
    }

    public function download(Application $application)
    {
        return redirect()->route('applications.show', $application->id);
    }

    public function proxyGroups($programId)
    {
        $groups = $this->apiService->getGroups($programId);
        return response()->json($groups);
    }

    public function proxySubjects($programId, $groupId)
    {
        $subjects = $this->apiService->getHscCourses($programId, $groupId);
        return response()->json($subjects);
    }

    public function proxyImage(Request $request)
    {
        $url = $request->query('url');
        if (!$url) {
            return response('No URL provided', 400);
        }

        // Clean trailing slash after file extension (.jpg/, .png/, etc.)
        $url = preg_replace('/(\.(jpg|jpeg|png|webp|svg|gif))\/?$/i', '$1', trim($url));

        // Check if local public file (storage or images etc)
        if (str_starts_with($url, '/storage/') || str_starts_with($url, 'storage/') || str_starts_with($url, '/images/') || str_starts_with($url, '/fonts/') || str_starts_with($url, 'images/') || str_starts_with($url, 'fonts/')) {
            $localPath = public_path(ltrim($url, '/'));
            if (file_exists($localPath)) {
                return response()->file($localPath, [
                    'Access-Control-Allow-Origin' => '*',
                    'Cache-Control' => 'public, max-age=86400',
                ]);
            }
        }

        // If not full URL, prepend external base URL
        if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://')) {
            $baseUrl = rtrim(config('services.external_api.base_url'), '/');
            $url = $baseUrl . '/' . ltrim($url, '/');
        }

        // SSRF protection: validate URL is not targeting internal/private IPs
        $parsedUrl = parse_url($url);
        if (!$parsedUrl || !isset($parsedUrl['host'])) {
            return response('Invalid URL', 400);
        }
        $host = $parsedUrl['host'];
        // Block internal IPs
        if (filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            // Allow localhost for development only if explicitly configured
            if (!in_array($host, ['127.0.0.1', 'localhost']) && config('app.env') !== 'local') {
                return response('Internal URLs not allowed', 403);
            }
        }

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(6)->withHeaders([
                'X-API-Key' => config('services.external_api.secret_key'),
            ])->get($url);

            if ($response->successful()) {
                $contentType = $response->header('Content-Type') ?: 'image/jpeg';
                return response($response->body(), 200)
                    ->header('Content-Type', $contentType)
                    ->header('Access-Control-Allow-Origin', '*')
                    ->header('Cache-Control', 'public, max-age=86400');
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Proxy image fetch failed for URL: ' . substr($url, 0, 200) . ' - ' . $e->getMessage());
        }

        return response('Image not found', 404);
    }


    protected function generatePinCode($session, $sessionId = null)
    {
        $prefix = '00';

        // 1) If session name contains year range like "2024-2025" or "2024-25" or "2024/2025", extract the 2-digit end year
        if (preg_match('/(?:20)?(\d{2})\s*[-–\/]\s*(?:20)?(\d{2})/', (string)$session, $matches)) {
            $prefix = $matches[2];
        } elseif (preg_match('/(\d{2,4})/', (string)$session, $matches)) {
            $prefix = substr($matches[1], -2);
        }

        // 2) If prefix is still "00", try to find it from an existing application with same session
        if ($prefix === '00' && $sessionId) {
            $existing = Application::where('session', $sessionId)
                ->whereRaw('LENGTH(pinCode) = 6')
                ->where('pinCode', 'NOT LIKE', '00%')
                ->orderByDesc('id')
                ->value('pinCode');
            if ($existing && strlen($existing) === 6) {
                $prefix = substr($existing, 0, 2);
            }
        }

        // 3) Fallback if still unknown: use current year 2 digits
        if ($prefix === '00') {
            $prefix = date('y');
        }

        // Get the max sequence number for this prefix with row locking to prevent race conditions
        $maxSeq = DB::table('applications')
            ->where('pinCode', 'LIKE', $prefix . '%')
            ->whereRaw('LENGTH(pinCode) = 6')
            ->lockForUpdate()
            ->selectRaw('MAX(CAST(SUBSTRING(pinCode, 3, 4) AS UNSIGNED)) as max_seq')
            ->value('max_seq');

        $nextSeq = ((int) $maxSeq) + 1;
        $pinCode = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);

        // Ensure strict uniqueness in case of any gaps or existing entries
        while (DB::table('applications')->where('pinCode', $pinCode)->lockForUpdate()->exists()) {
            $nextSeq++;
            $pinCode = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
        }

        return $pinCode;
    }
}
