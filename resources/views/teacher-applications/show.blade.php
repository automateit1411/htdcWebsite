@extends('layouts.app')

@section('title', 'Teacher Application - Hazera-Taju Degree College')

@section('content')
<div class="flex flex-col items-center w-full overflow-x-auto bg-gray-50 min-h-screen py-8">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="{{ asset('js/teacherApplicationPdf.js') }}"></script>

    <div class="mb-4 flex gap-4 no-print">
        <button id="downloadBtn" onclick="downloadPdf()" class="px-6 py-2 bg-[#0d3a37] text-white rounded font-medium shadow hover:bg-[rgb(20,89,84)] transition-colors">
            Download PDF
        </button>
        <a href="/" class="px-6 py-2 bg-gray-600 text-white rounded font-medium shadow hover:bg-gray-700 transition-colors">
            Back to Home
        </a>
    </div>

    <div id="preview-content" class="bg-white shadow-lg min-w-[750px] w-[750px] p-8 relative mx-auto text-black border">
        <div class="text-center border-b-2 border-[#0d3a37] pb-4 mb-4">
            <h1 class="text-2xl font-bold uppercase text-[#0d3a37]">Hazera-Taju Degree College</h1>
            <p class="text-sm font-bold text-[#0d3a37]/80">Teacher Recruitment Application</p>
            <p class="text-xs text-gray-600">Chandgaon, Chattogram</p>
            <div class="mt-2 inline-block bg-white px-3 py-1 rounded border border-[#0d3a37] text-xs font-mono font-bold">
                PIN: {{ $application->pinCode ?? $application->applicationCode }}
            </div>
        </div>

        <table class="min-w-full border border-gray-200 text-sm">
            <tbody>
                <tr class="border-t">
                    <th class="text-left px-3 py-2 bg-gray-50 w-1/3">Name (English)</th>
                    <td class="px-3 py-2 font-bold">{{ $application->teacherName }}</td>
                    <td rowspan="6" class="w-32 border-l p-1 align-top text-center">
                        @if($application->profileScan)
                            <img src="{{ $application->profileScan }}" class="w-28 h-32 object-cover mx-auto border" />
                        @else
                            <div class="w-28 h-32 bg-gray-100 flex items-center justify-center text-xs text-gray-400 mx-auto border">No Photo</div>
                        @endif
                    </td>
                </tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">Name (Bangla)</th><td class="px-3 py-2">{{ $application->teacherNameBangla }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">Mobile Number</th><td class="px-3 py-2">{{ $application->mobile }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">Email Address</th><td class="px-3 py-2">{{ $application->email }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">Father's Name</th><td class="px-3 py-2">{{ $application->fatherName }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">Mother's Name</th><td class="px-3 py-2">{{ $application->motherName }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">Religion / Blood Group</th><td class="px-3 py-2">{{ $application->religion }} / {{ $application->bloodGroup }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">Date of Birth</th><td class="px-3 py-2">{{ $application->dob }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">NID Number</th><td class="px-3 py-2">{{ $application->nid }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">Address</th><td colspan="2" class="px-3 py-2">{{ $application->presentAddress }}, {{ $application->upazilaThana }}, {{ $application->zillaPostOffice }}</td></tr>
                
                <tr class="border-t bg-[#0d3a37]/5"><th colspan="3" class="px-3 py-2 text-center font-bold text-[#0d3a37] uppercase tracking-wider text-xs">Academic & Professional Info</th></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">SSC Board / Year / Result</th><td colspan="2" class="px-3 py-2">{{ $application->sscBoard }} / {{ $application->sscYear }} / {{ $application->sscResult }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">HSC Board / Year / Result</th><td colspan="2" class="px-3 py-2">{{ $application->hsceBoard }} / {{ $application->hscYear }} / {{ $application->hscResult }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">Graduation Subject / Result</th><td colspan="2" class="px-3 py-2">{{ $application->graduationSubject }} / {{ $application->graduationResult }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">Masters Result</th><td colspan="2" class="px-3 py-2">{{ $application->mastersResult }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">B.Ed / M.Ed</th><td colspan="2" class="px-3 py-2">{{ $application->bedResult }} / {{ $application->medResult }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">Recruitment Subject</th><td colspan="2" class="px-3 py-2 font-bold text-[#0d3a37]/80">{{ $application->subject }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">Institution Type</th><td colspan="2" class="px-3 py-2">{{ $application->institutionType }}</td></tr>
                <tr class="border-t"><th class="text-left px-3 py-2 bg-gray-50">Previous Institution</th><td colspan="2" class="px-3 py-2">{{ $application->previousInstitution }} ({{ $application->previousDesignation }})</td></tr>
            </tbody>
        </table>

        <div class="mt-16 flex justify-between px-4 pb-8">
            <div class="text-center">
                <div class="w-40 border-t border-black mx-auto mb-1"></div>
                <p class="text-xs font-bold uppercase">Applicant's Signature</p>
                <p class="text-[10px] text-gray-500">Date: {{ $application->created_at->format('d M Y') }}</p>
            </div>
            <div class="text-center">
                <div class="w-40 border-t border-black mx-auto mb-1"></div>
                <p class="text-xs font-bold uppercase">Principal's Signature</p>
            </div>
        </div>

        <div class="mt-8 text-center text-[10px] text-gray-400 border-t pt-2">
            This is a computer generated application form for Hazera-Taju Degree College.
        </div>
    </div>
</div>

<script>
    const appData = @json($application->toArray());

    async function downloadPdf() {
        const btn = document.getElementById('downloadBtn');
        btn.disabled = true;
        btn.textContent = 'Generating...';
        try {
            await generateTeacherApplicationPdf(appData);
            btn.textContent = 'Download Again';
        } catch (e) {
            console.error(e);
            alert('PDF error: ' + e.message);
            btn.textContent = 'Download PDF';
        }
        btn.disabled = false;
    }
</script>

<style>
@media print {
    .no-print { display: none !important; }
}
</style>
@endsection
