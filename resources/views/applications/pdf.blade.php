<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Application PDF - {{ $application->pinCode }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <style>
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="bg-gray-200 py-6">

    <div class="no-print max-w-[794px] mx-auto mb-4 bg-white border border-gray-300 rounded-lg shadow px-4 py-3 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="text-sm font-bold text-gray-700">PIN Code:</span>
            <span class="font-mono text-lg font-extrabold tracking-wider text-[#0d3a37] bg-amber-100 border border-amber-300 rounded px-3 py-1">{{ $application->pinCode }}</span>
        </div>
        <div class="flex items-center gap-3">
            <button id="downloadBtn" onclick="downloadPdf()" class="px-6 py-2 bg-[#0d3a37] text-white rounded-lg shadow hover:bg-[rgb(20,89,84)] font-bold text-sm">Download PDF</button>
        </div>
    </div>

    <div id="preview-content" class="max-w-[794px] mx-auto bg-white border border-gray-300 rounded-lg shadow-lg p-6 printable-form" style="position:relative; overflow:hidden;">

        {{-- Watermark --}}
        <img src="{{ asset('images/logo.png') }}" style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); width:420px; height:auto; opacity:0.08; pointer-events:none; z-index:0;" alt="">

        {{-- Header --}}
        <div class="flex items-center justify-between border-b-2 border-[#0d3a37] pb-3 mb-3 bg-[#bde8df] rounded px-3 py-2" style="position:relative; z-index:1;">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-[75px] h-[85px] border border-gray-300 rounded">
            <div class="text-center flex-1">
                <div class="text-[15px] font-extrabold text-black uppercase">Hazera-Taju Degree College</div>
                <div class="text-[10px] font-semibold text-black">B.Sc Chattar, Chandgaon, Chattogram</div>
                <div class="text-[11px] font-bold text-black">Application Form for Admission</div>
                <div class="text-[11px] font-bold text-black mt-0.5">Session :
                    {{ $application->session }}
                </div>
                <div class="text-[11px] font-bold text-[#0d3a37] mt-0.5">Group :
                    @php
                        $groupObj = collect($options['groups'] ?? [])->firstWhere('id', $application->group);
                    @endphp
                    {{ $groupObj->name ?? $application->group }}
                </div>
            </div>
            @if($application->sPicture)
                <img src="{{ $application->sPicture }}" alt="Student" class="w-[80px] h-[100px] border-2 border-[#0d3a37] object-cover rounded">
            @else
                <div class="w-[80px] h-[100px] border-2 border-[#0d3a37] flex items-center justify-center text-gray-400 text-[9px] rounded">Photo</div>
            @endif
        </div>

        {{-- PIN / Date / Roll --}}
        @php
            $groupColor = '#0d3a37';
            $groupObj2 = collect($options['groups'] ?? [])->firstWhere('id', $application->group);
            if ($groupObj2 && !empty($groupObj2->color)) $groupColor = $groupObj2->color;
        @endphp
        <div class="rounded-sm px-3 py-1.5 mb-2 shadow-sm text-white border border-t border-gray-300 border-t-white flex items-center justify-between gap-3" style="background:{{ $groupColor }}; position:relative; z-index:1;">
            <div class="flex items-center gap-2">
                <span class="font-bold text-[11px]">PIN CODE:</span>
                <span class="bg-white text-black font-mono font-bold text-[10px] px-2 py-0.5 rounded border border-gray-400 min-w-[70px] text-center">{{ $application->pinCode }}</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="font-bold text-[11px]">Admission Date:</span>
                <span class="bg-white text-black font-mono font-bold text-[10px] px-2 py-0.5 rounded border border-gray-400 min-w-[90px] text-center">{{ $application->created_at ? $application->created_at->format('d/m/Y') : '' }}</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="font-bold text-[11px]">Class Roll:</span>
                <span class="bg-white text-black font-mono font-bold text-[10px] px-2 py-0.5 rounded border border-gray-400 min-w-[70px] text-center">&nbsp;</span>
            </div>
        </div>

        {{-- 1. Students Information --}}
        <div class="border border-[#0d3a37] rounded mb-3" style="position:relative; z-index:1;">
            <div class="bg-[#0d3a37] text-white text-[11px] font-bold px-3 py-1 rounded-t">1. Students Information</div>
            <div class="p-3 text-[10px]">
                <div class="grid grid-cols-3 gap-2 mb-1">
                    <div><span class="font-semibold">Student Name (In English) :</span> <span class="font-bold">{{ strtoupper($application->sNameEnglish) }}</span></div>
                    <div><span class="font-semibold">(In Bangla) :</span> <span class="font-bold">{{ $application->sNameBangla }}</span></div>
                    <div><span class="font-semibold">Blood Group :</span> <span class="font-bold">{{ $application->bloodGroup }}</span></div>
                </div>
                <div class="grid grid-cols-5 gap-2 mb-1">
                    <div><span class="font-semibold">Religion :</span> <span class="font-bold">{{ $application->religion }}</span></div>
                    <div><span class="font-semibold">Gender :</span> <span class="font-bold">{{ $application->gender }}</span></div>
                    <div><span class="font-semibold">Date of Birth :</span> <span class="font-bold">{{ $application->dob ? \Carbon\Carbon::parse($application->dob)->format('Y-m-d') : '' }}</span></div>
                    <div><span class="font-semibold">Birth Registration No. :</span> <span class="font-bold">{{ $application->bitId }}</span></div>
                    <div></div>
                </div>
                <div class="grid grid-cols-5 gap-2 mb-1">
                    <div><span class="font-semibold">Nationality :</span> <span class="font-bold">{{ $application->nationality }}</span></div>
                    <div><span class="font-semibold">Marital Status :</span> <span class="font-bold">{{ $application->maritalStatus }}</span></div>
                    <div><span class="font-semibold">Mobile No :</span> <span class="font-bold">{{ $application->sMobileNo }}</span></div>
                    <div><span class="font-semibold">NID :</span> <span class="font-bold">{{ $application->nid }}</span></div>
                    <div></div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div><span class="font-semibold">Hobby :</span> <span class="font-bold">{{ $application->hobby }}</span></div>
                    <div><span class="font-semibold">Extra Curricular :</span> <span class="font-bold">{{ $application->extracurriculam }}</span></div>
                </div>
            </div>
        </div>

        {{-- 2. Father's Information --}}
        <div class="border border-[#0d3a37] rounded mb-3" style="position:relative; z-index:1;">
            <div class="bg-[#0d3a37] text-white text-[11px] font-bold px-3 py-1 rounded-t">2. Father's Information</div>
            <div class="p-3 text-[10px]">
                <div class="grid grid-cols-4 gap-2 mb-1">
                    <div class="col-span-2"><span class="font-semibold">Father's Name :</span> <span class="font-bold">{{ strtoupper($application->fName) }}</span></div>
                    <div><span class="font-semibold">NID :</span> <span class="font-bold">{{ $application->fNid }}</span></div>
                    <div><span class="font-semibold">Qualification :</span> <span class="font-bold">
                        @php $fq = collect($options['qualifications'] ?? [])->firstWhere('id', $application->fQualification); @endphp
                        {{ $fq->name ?? $application->fQualification }}
                    </span></div>
                </div>
                <div class="grid grid-cols-4 gap-2">
                    <div><span class="font-semibold">Occupation :</span> <span class="font-bold">
                        @php $fo = collect($options['occupations'] ?? [])->firstWhere('id', $application->fOccupation); @endphp
                        {{ $fo->name ?? $application->fOccupation }}
                    </span></div>
                    <div><span class="font-semibold">Income (Monthly) :</span> <span class="font-bold">{{ $application->fMonthlyIncome }}</span></div>
                    <div><span class="font-semibold">(Yearly) :</span> <span class="font-bold">{{ ($application->fMonthlyIncome ?? 0) * 12 }}</span></div>
                    <div><span class="font-semibold">Mobile No :</span> <span class="font-bold">{{ $application->fMobileNo }}</span></div>
                </div>
            </div>
        </div>

        {{-- 3. Mother's Information --}}
        <div class="border border-[#0d3a37] rounded mb-3" style="position:relative; z-index:1;">
            <div class="bg-[#0d3a37] text-white text-[11px] font-bold px-3 py-1 rounded-t">3. Mother's Information</div>
            <div class="p-3 text-[10px]">
                <div class="grid grid-cols-4 gap-2 mb-1">
                    <div class="col-span-2"><span class="font-semibold">Mother's Name :</span> <span class="font-bold">{{ strtoupper($application->mName) }}</span></div>
                    <div><span class="font-semibold">NID :</span> <span class="font-bold">{{ $application->mNid }}</span></div>
                    <div><span class="font-semibold">Qualification :</span> <span class="font-bold">
                        @php $mq = collect($options['qualifications'] ?? [])->firstWhere('id', $application->mQualification); @endphp
                        {{ $mq->name ?? $application->mQualification }}
                    </span></div>
                </div>
                <div class="grid grid-cols-4 gap-2">
                    <div><span class="font-semibold">Occupation :</span> <span class="font-bold">
                        @php $mo = collect($options['occupations'] ?? [])->firstWhere('id', $application->mOccupation); @endphp
                        {{ $mo->name ?? $application->mOccupation }}
                    </span></div>
                    <div><span class="font-semibold">Income (Monthly) :</span> <span class="font-bold">{{ $application->mMonthlyIncome }}</span></div>
                    <div><span class="font-semibold">(Yearly) :</span> <span class="font-bold">{{ ($application->mMonthlyIncome ?? 0) * 12 }}</span></div>
                    <div><span class="font-semibold">Mobile No :</span> <span class="font-bold">{{ $application->mMobileNo }}</span></div>
                </div>
            </div>
        </div>

        {{-- 4. Total Yearly Income --}}
        <div class="border border-[#0d3a37] rounded mb-3" style="position:relative; z-index:1;">
            <div class="bg-[#0d3a37] text-white text-[11px] font-bold px-3 py-1 rounded-t">4. Total Yearly Income (Father's & Mother's)</div>
            <div class="p-3 text-[10px]">
                <span class="font-bold">{{ (($application->fMonthlyIncome ?? 0) + ($application->mMonthlyIncome ?? 0)) * 12 }}</span>
            </div>
        </div>

        {{-- 5. Address --}}
        <div class="border border-[#0d3a37] rounded mb-3" style="position:relative; z-index:1;">
            <div class="bg-[#0d3a37] text-white text-[11px] font-bold px-3 py-1 rounded-t">5. Address</div>
            <div class="p-3 text-[10px]">
                <div class="font-semibold mb-1">Permanent Address:</div>
                <div class="grid grid-cols-4 gap-2 mb-2">
                    <div><span class="font-semibold">Vill/Block/Area :</span> <span class="font-bold">{{ $application->permanentAddressVil }}</span></div>
                    <div><span class="font-semibold">Post office :</span> <span class="font-bold">{{ $application->permanentAddressPO }}</span></div>
                    <div><span class="font-semibold">Thana :</span> <span class="font-bold">{{ $application->permanentAddressPS }}</span></div>
                    <div><span class="font-semibold">District :</span> <span class="font-bold">
                        @php $pd = collect($options['districts'] ?? [])->firstWhere('id', $application->permanentAddressDist); @endphp
                        {{ $pd->name ?? $application->permanentAddressDist }}
                    </span></div>
                </div>
                <div class="font-semibold mb-1">Present Address:</div>
                <div class="grid grid-cols-4 gap-2">
                    <div><span class="font-semibold">Vill/Block/Area :</span> <span class="font-bold">{{ $application->presentAddressVil }}</span></div>
                    <div><span class="font-semibold">Post office :</span> <span class="font-bold">{{ $application->presentAddressPO }}</span></div>
                    <div><span class="font-semibold">Thana :</span> <span class="font-bold">{{ $application->presentAddressPS }}</span></div>
                    <div><span class="font-semibold">District :</span> <span class="font-bold">
                        @php $prd = collect($options['districts'] ?? [])->firstWhere('id', $application->presentAddressDist); @endphp
                        {{ $prd->name ?? $application->presentAddressDist }}
                    </span></div>
                </div>
            </div>
        </div>

        {{-- 6. Guardian's Information --}}
        <div class="border border-[#0d3a37] rounded mb-3" style="position:relative; z-index:1;">
            <div class="bg-[#0d3a37] text-white text-[11px] font-bold px-3 py-1 rounded-t">6. Guardian's Information</div>
            <div class="p-3 text-[10px]">
                <div class="grid grid-cols-3 gap-2 mb-1">
                    <div class="col-span-2"><span class="font-semibold">Guardian's Name :</span> <span class="font-bold">{{ strtoupper($application->gName) }}</span></div>
                    <div><span class="font-semibold">NID :</span> <span class="font-bold">{{ $application->gNid }}</span></div>
                </div>
                <div class="grid grid-cols-4 gap-2">
                    <div><span class="font-semibold">Mobile No :</span> <span class="font-bold">{{ $application->gMobileNo }}</span></div>
                    <div><span class="font-semibold">E-mail :</span> <span class="font-bold">{{ $application->gEmail }}</span></div>
                    <div><span class="font-semibold">Relation :</span> <span class="font-bold">{{ $application->gRelation }}</span></div>
                    <div><span class="font-semibold">Address :</span> <span class="font-bold">{{ $application->gAddress }}</span></div>
                </div>
            </div>
        </div>

        {{-- 7. Reference's Information --}}
        @if($application->refName)
        <div class="border border-[#0d3a37] rounded mb-3" style="position:relative; z-index:1;">
            <div class="bg-[#0d3a37] text-white text-[11px] font-bold px-3 py-1 rounded-t">7. Reference's Information</div>
            <div class="p-3 text-[10px]">
                <div class="grid grid-cols-4 gap-2">
                    <div><span class="font-semibold">Name :</span> <span class="font-bold">{{ strtoupper($application->refName) }}</span></div>
                    <div><span class="font-semibold">NID :</span> <span class="font-bold">{{ $application->refNid }}</span></div>
                    <div><span class="font-semibold">Relation :</span> <span class="font-bold">{{ $application->refRelation }}</span></div>
                    <div><span class="font-semibold">Mobile No :</span> <span class="font-bold">{{ $application->refMobileNo }}</span></div>
                </div>
            </div>
        </div>
        @endif

        {{-- 8. Educational Information --}}
        <div class="border border-[#0d3a37] rounded mb-3" style="position:relative; z-index:1;">
            <div class="bg-[#0d3a37] text-white text-[11px] font-bold px-3 py-1 rounded-t">8. Educational Information</div>
            <div class="p-3 text-[10px]">
                <div class="grid grid-cols-6 gap-2 mb-1">
                    <div><span class="font-semibold">Exam name :</span> <span class="font-bold">SSC</span></div>
                    <div><span class="font-semibold">Roll No :</span> <span class="font-bold">{{ $application->rollNo1 }}</span></div>
                    <div><span class="font-semibold">Reg. No :</span> <span class="font-bold">{{ $application->regNo1 }}</span></div>
                    <div><span class="font-semibold">Session :</span> <span class="font-bold">{{ $application->sessionExam1 }}</span></div>
                    <div><span class="font-semibold">GPA :</span> <span class="font-bold">{{ $application->gpa1 }}</span></div>
                    <div><span class="font-semibold">Board :</span> <span class="font-bold">
                        @php $b1 = collect($options['boards'] ?? [])->firstWhere('id', $application->Board1); @endphp
                        {{ $b1->name ?? $application->Board1 }}
                    </span></div>
                </div>
                <div class="grid grid-cols-6 gap-2">
                    <div><span class="font-semibold">Passing Year :</span> <span class="font-bold">{{ $application->passingYear1 }}</span></div>
                </div>
            </div>
        </div>

        {{-- 9. Subject Information --}}
        <div class="border border-[#0d3a37] rounded mb-3" style="position:relative; z-index:1;">
            <div class="bg-[#0d3a37] text-white text-[11px] font-bold px-3 py-1 rounded-t">9. Subject Information</div>
            <div class="p-3 text-[10px] grid grid-cols-3 gap-4">
                <div>
                    <span class="font-semibold">Compulsory Subject :</span><br>
                    @if($application->compulsory1)
                        @php $c1 = collect($options['subjects'] ?? [])->firstWhere('id', $application->compulsory1); @endphp
                        i. {{ $c1->name ?? $application->compulsory1 }}<br>
                    @endif
                    @if($application->compulsory2)
                        @php $c2 = collect($options['subjects'] ?? [])->firstWhere('id', $application->compulsory2); @endphp
                        ii. {{ $c2->name ?? $application->compulsory2 }}<br>
                    @endif
                    @if($application->compulsory3)
                        @php $c3 = collect($options['subjects'] ?? [])->firstWhere('id', $application->compulsory3); @endphp
                        iii. {{ $c3->name ?? $application->compulsory3 }}
                    @endif
                </div>
                <div>
                    <span class="font-semibold">Elective Subject :</span><br>
                    @if($application->elective1)
                        @php $e1 = collect($options['subjects'] ?? [])->firstWhere('id', $application->elective1); @endphp
                        iv. {{ $e1->name ?? $application->elective1 }}<br>
                    @endif
                    @if($application->elective2)
                        @php $e2 = collect($options['subjects'] ?? [])->firstWhere('id', $application->elective2); @endphp
                        v. {{ $e2->name ?? $application->elective2 }}<br>
                    @endif
                    @if($application->elective3)
                        @php $e3 = collect($options['subjects'] ?? [])->firstWhere('id', $application->elective3); @endphp
                        vi. {{ $e3->name ?? $application->elective3 }}
                    @endif
                </div>
                <div>
                    <span class="font-semibold">Optional Subject :</span><br>
                    @if($application->optional)
                        @php $o1 = collect($options['subjects'] ?? [])->firstWhere('id', $application->optional); @endphp
                        vii. {{ $o1->name ?? $application->optional }}
                    @endif
                </div>
            </div>
        </div>

        {{-- Signatures --}}
        <div class="flex justify-between mt-10 px-4 text-[10px] font-bold" style="position:relative; z-index:1;">
            <div class="text-center"><div class="border-t border-black w-32 mb-1">Applicant's Signature</div></div>
            <div class="text-center"><div class="border-t border-black w-32 mb-1">Guardian's Signature</div></div>
            <div class="text-center"><div class="border-t border-black w-32 mb-1">Principal's Signature</div></div>
        </div>

    </div>

    <script src="{{ asset('js/studentapplicationPdf.js') }}"></script>
    <script>
        const appData = @json($application->toArray());
        const optionsData = @json($options);

        function getNameById(list, id) {
            if (!id) return '';
            const item = (list || []).find(x => x.id == id);
            return item ? (item.name || item.group || item.session || '') : id;
        }

        function getSubjectName(id) {
            if (!id) return '';
            const s = (optionsData.subjects || []).find(x => x.id == id);
            return s ? s.name + ' [' + s.code + ']' : id;
        }

        async function downloadPdf() {
            const btn = document.getElementById('downloadBtn');
            btn.disabled = true;
            btn.textContent = 'Generating...';
            try {
                await generateStudentApplicationPdf(appData, optionsData, getNameById, getSubjectName);
                btn.textContent = 'Download Again';
            } catch (e) {
                console.error(e);
                alert('PDF error: ' + e.message);
                btn.textContent = 'Download PDF';
            }
            btn.disabled = false;
        }

        window.addEventListener('load', function() {
            setTimeout(function() { downloadPdf(); }, 500);
        });
    </script>
</body>
</html>
