@extends('layouts.app')

@section('title', 'Teacher Application - Hazera-Taju Degree College')

@section('content')
<div class="mx-auto max-w-5xl" x-data="teacherMultiStepForm()">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="{{ asset('js/teacherApplicationPdf.js') }}"></script>

    <div class="rounded-lg shadow border border-gray-200 bg-white">
        <div class="px-4 py-2 bg-[#0d3a37] text-white font-semibold text-center flex items-center justify-center uppercase tracking-wide">
            <img src="{{ asset('icons/teacherform.svg') }}" alt="Teacher Application" class="inline-block w-8 h-8 mr-2 p-1" />
            Teacher Recruitment Application
        </div>
        
        <form id="teacher-application-form" action="{{ route('teacher-applications.store') }}" method="POST" enctype="multipart/form-data" class="p-0">
            @csrf
            
            <!-- Progress Bar -->
            <div class="px-6 pt-6">
                <div class="flex justify-between mb-2">
                    <template x-for="(step, index) in steps" :key="index">
                        <div class="text-[10px] md:text-xs font-bold uppercase" :class="currentStep >= (index + 1) ? 'text-[rgb(20,89,84)]' : 'text-gray-400'" x-text="step"></div>
                    </template>
                </div>
                <div class="w-full bg-gray-200 h-1.5 rounded-full overflow-hidden">
                    <div class="bg-[rgb(20,89,84)] h-full transition-all duration-500" :style="`width: ${(currentStep / steps.length) * 100}%`"></div>
                </div>
            </div>

            <div class="p-6">
                <!-- Errors -->
                <div x-show="showErrors && Object.keys(errors).length > 0" class="mb-4 rounded border border-red-300 bg-red-50 text-red-700 px-3 py-3 text-lg" x-cloak>
                    <div class="font-bold uppercase text-xs mb-1">Please correct the following:</div>
                    <ul class="list-disc list-inside">
                        <template x-for="(error, key) in errors" :key="key">
                            <li x-text="error"></li>
                        </template>
                    </ul>
                </div>

                <!-- Step 1: Personal Info + Photo -->
                <div x-show="currentStep === 1" class="relative mt-3" x-cloak>
                    <div class="absolute top-[-12px] left-4 text-[10px] font-bold uppercase text-gray-100 bg-[rgb(20,89,84)] px-2 py-1">Step 1: Personal Information</div>
                    <div class="border border-[rgb(20,89,84)] p-6 pt-8">
                        <!-- Photo + Name Row -->
                        <div class="flex flex-col md:flex-row gap-6 mb-6">
                            <!-- Profile Photo -->
                            <div class="flex-shrink-0">
                                <label class="text-base font-bold text-gray-600 uppercase block mb-2">Profile Photo <span class="text-red-600">*</span></label>
                                <div class="flex items-center space-x-4">
                                    <img :src="formData.photoPreview" class="w-28 h-32 object-cover border-2 border-[rgb(20,89,84)] rounded shadow-sm" />
                                    <div>
                                        <input type="file" name="photo" accept="image/*" @change="handleFileChange($event, 'photo')" class="text-xs file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#0d3a37]/10 file:text-[#0d3a37] hover:file:bg-[#0d3a37]/20" />
                                        <p class="text-[10px] text-gray-400 mt-1">JPG/PNG, Max 2MB</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Names -->
                            <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-base font-bold text-gray-600 uppercase">Teacher Name (English) <span class="text-red-600">*</span></label>
                                    <input name="teacherName" class="mt-1 w-full border rounded px-3 py-3 text-lg" :class="errors.teacherName ? 'border-red-500' : 'border-gray-300'" x-model="formData.teacherName" />
                                </div>
                                <div>
                                    <label class="text-base font-bold text-gray-600 uppercase">Teacher Name (Bangla)</label>
                                    <input name="teacherNameBangla" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg bn-font" x-model="formData.teacherNameBangla" />
                                </div>
                            </div>
                        </div>

                        <!-- Contact + Family Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-base font-bold text-gray-600 uppercase">Mobile Number <span class="text-red-600">*</span></label>
                                <input name="mobile" class="mt-1 w-full border rounded px-3 py-3 text-lg" :class="errors.mobile ? 'border-red-500' : 'border-gray-300'" x-model="formData.mobile" placeholder="01XXXXXXXXX" />
                            </div>
                            <div>
                                <label class="text-base font-bold text-gray-600 uppercase">Email</label>
                                <input type="email" name="email" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg" x-model="formData.email" />
                            </div>
                            <div>
                                <label class="text-base font-bold text-gray-600 uppercase">Father's Name</label>
                                <input name="fatherName" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg" x-model="formData.fatherName" />
                            </div>
                            <div>
                                <label class="text-base font-bold text-gray-600 uppercase">Mother's Name</label>
                                <input name="motherName" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg" x-model="formData.motherName" />
                            </div>
                            <div>
                                <label class="text-base font-bold text-gray-600 uppercase">Religion</label>
                                <select name="religion" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg" x-model="formData.religion">
                                    <option value="">Select</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Hinduism">Hinduism</option>
                                    <option value="Christianity">Christianity</option>
                                    <option value="Buddhism">Buddhism</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-base font-bold text-gray-600 uppercase">Blood Group</label>
                                <select name="bloodGroup" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg" x-model="formData.bloodGroup">
                                    <option value="">Select</option>
                                    <template x-for="bg in bloodGroups" :key="bg">
                                        <option :value="bg" x-text="bg"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="text-base font-bold text-gray-600 uppercase">Date of Birth</label>
                                <input type="date" name="dob" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg" x-model="formData.dob" />
                            </div>
                            <div>
                                <label class="text-base font-bold text-gray-600 uppercase">National ID (NID)</label>
                                <input type="number" name="nid" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg" x-model="formData.nid" />
                            </div>
                        </div>

                        <!-- NID Scan -->
                        <div class="mt-4 border-t pt-4">
                            <label class="text-base font-bold text-gray-600 uppercase">NID Scan (PDF/Image)</label>
                            <input type="file" name="nidScan" accept=".pdf,image/*" @change="handleFileChange($event, 'nidScan')" class="mt-1 block w-full text-xs file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#0d3a37]/10 file:text-[#0d3a37] hover:file:bg-[#0d3a37]/20" />
                        </div>
                    </div>
                </div>

                <!-- Step 2: Address -->
                <div x-show="currentStep === 2" class="relative mt-3" x-cloak>
                    <div class="absolute top-[-12px] left-4 text-[10px] font-bold uppercase text-gray-100 bg-[rgb(20,89,84)] px-2 py-1">Step 2: Address</div>
                    <div class="border border-[rgb(20,89,84)] p-6 pt-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="text-base font-bold text-gray-600 uppercase">Present Address</label>
                                <input name="presentAddress" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg" x-model="formData.presentAddress" />
                            </div>
                            <div>
                                <label class="text-base font-bold text-gray-600 uppercase">Upazila/Thana</label>
                                <input name="upazilaThana" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg" x-model="formData.upazilaThana" />
                            </div>
                            <div>
                                <label class="text-base font-bold text-gray-600 uppercase">District/Post Office</label>
                                <input name="zillaPostOffice" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg" x-model="formData.zillaPostOffice" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 3: SSC/HSC Education -->
                <div x-show="currentStep === 3" class="relative mt-3" x-cloak>
                    <div class="absolute top-[-12px] left-4 text-[10px] font-bold uppercase text-gray-100 bg-[rgb(20,89,84)] px-2 py-1">Step 3: SSC / HSC Education</div>
                    <div class="space-y-6 border border-[rgb(20,89,84)] p-6 pt-8">
                        <!-- SSC -->
                        <div class="border p-4 rounded bg-gray-50 relative">
                            <div class="absolute -top-3 left-3 bg-[rgb(20,89,84)] text-white px-2 py-0.5 text-[10px] font-bold uppercase rounded">SSC / Equivalent</div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2">
                                <div>
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Exam Type</label>
                                    <input name="sscExamType" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg text-lg bg-gray-100" x-model="formData.sscExamType" readonly />
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Board</label>
                                    <select name="sscBoard" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg text-lg bg-white" x-model="formData.sscBoard">
                                        <option value="">Select</option>
                                        <template x-for="b in boards" :key="b">
                                            <option :value="b" x-text="b"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Year</label>
                                    <select name="sscYear" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg text-lg bg-white" x-model="formData.sscYear">
                                        <option value="">Select</option>
                                        <template x-for="y in teacherYears" :key="y">
                                            <option :value="y" x-text="y"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Result/GPA</label>
                                    <input name="sscResult" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg text-lg bg-white" x-model="formData.sscResult" />
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Registration No</label>
                                    <input name="sscRegistrationNo" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg text-lg bg-white" x-model="formData.sscRegistrationNo" />
                                </div>
                                <div></div>
                                <!-- SSC Document - Single upload with clear label -->
                                <div class="md:col-span-3">
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Documents (PDF) <span class="text-red-500">*</span></label>
                                    <p class="text-[9px] text-gray-400 mb-1">Upload SSC Marksheet / Certificate / Tabulation Sheet (Combined PDF)</p>
                                    <input type="file" name="sscMarksheetScan" accept=".pdf" class="mt-1 block w-full text-[10px] file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-[#0d3a37]/10 file:text-[#0d3a37]" />
                                </div>
                            </div>
                        </div>
                        
                        <!-- HSC -->
                        <div class="border p-4 rounded bg-gray-50 relative">
                            <div class="absolute -top-3 left-3 bg-[rgb(20,89,84)] text-white px-2 py-0.5 text-[10px] font-bold uppercase rounded">HSC / Equivalent</div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2">
                                <div>
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Exam Type</label>
                                    <input name="hscExamType" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg text-lg bg-gray-100" x-model="formData.hscExamType" readonly />
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Board</label>
                                    <select name="hsceBoard" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg text-lg bg-white" x-model="formData.hsceBoard">
                                        <option value="">Select</option>
                                        <template x-for="b in boards" :key="b">
                                            <option :value="b" x-text="b"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Year</label>
                                    <select name="hscYear" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg text-lg bg-white" x-model="formData.hscYear">
                                        <option value="">Select</option>
                                        <template x-for="y in teacherYears" :key="y">
                                            <option :value="y" x-text="y"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Result/GPA</label>
                                    <input name="hscResult" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg text-lg bg-white" x-model="formData.hscResult" />
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Registration No</label>
                                    <input name="hscRegistrationNo" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg text-lg bg-white" x-model="formData.hscRegistrationNo" />
                                </div>
                                <div></div>
                                <!-- HSC Document - Single upload with clear label -->
                                <div class="md:col-span-3">
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Documents (PDF) <span class="text-red-500">*</span></label>
                                    <p class="text-[9px] text-gray-400 mb-1">Upload HSC Marksheet / Certificate / Tabulation Sheet (Combined PDF)</p>
                                    <input type="file" name="hscMarksheetScan" accept=".pdf" class="mt-1 block w-full text-[10px] file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-[#0d3a37]/10 file:text-[#0d3a37]" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Higher Education -->
                <div x-show="currentStep === 4" class="relative mt-3" x-cloak>
                    <div class="absolute top-[-12px] left-4 text-[10px] font-bold uppercase text-gray-100 bg-[rgb(20,89,84)] px-2 py-1">Step 4: Higher Education</div>
                    <div class="space-y-6 border border-[rgb(20,89,84)] p-6 pt-8 text-sm">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                            <!-- Graduation -->
                            <div class="border-b pb-4">
                                <h4 class="text-[10px] font-black uppercase text-[#0d3a37]/80 mb-2">Graduation (Honours/Degree)</h4>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="graduationExamType" x-model="formData.graduationExamType" placeholder="Exam Type" class="border p-2 rounded text-base" />
                                    <input type="text" name="graduationSubject" x-model="formData.graduationSubject" placeholder="Subject" class="border p-2 rounded text-base" />
                                    <input type="text" name="graduationResult" x-model="formData.graduationResult" placeholder="Result" class="border p-2 rounded text-base" />
                                    <select name="graduationYear" x-model="formData.graduationYear" class="border p-2 rounded text-base text-xs">
                                        <option value="">Year</option>
                                        <template x-for="y in teacherYears" :key="y"><option :value="y" x-text="y"></option></template>
                                    </select>
                                </div>
                                <div class="mt-2">
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Documents (PDF) <span class="text-red-500">*</span></label>
                                    <p class="text-[9px] text-gray-400 mb-1">Upload Marksheet / Certificate / Tabulation Sheet (Combined PDF)</p>
                                    <input type="file" name="graduationMarksheetScan" accept=".pdf" class="mt-1 block w-full text-[10px] file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-[#0d3a37]/10 file:text-[#0d3a37]" />
                                </div>
                            </div>
                            <!-- Masters -->
                            <div class="border-b pb-4">
                                <h4 class="text-[10px] font-black uppercase text-[#0d3a37]/80 mb-2">Masters</h4>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="mastersExamType" x-model="formData.mastersExamType" placeholder="Exam Type" class="border p-2 rounded text-base" />
                                    <input type="text" name="mastersResult" x-model="formData.mastersResult" placeholder="Result" class="border p-2 rounded text-base" />
                                    <select name="mastersYear" x-model="formData.mastersYear" class="border p-2 rounded text-base text-xs">
                                        <option value="">Year</option>
                                        <template x-for="y in teacherYears" :key="y"><option :value="y" x-text="y"></option></template>
                                    </select>
                                </div>
                                <div class="mt-2">
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Documents (PDF)</label>
                                    <p class="text-[9px] text-gray-400 mb-1">Upload Marksheet / Certificate / Tabulation Sheet (Combined PDF)</p>
                                    <input type="file" name="mastersCertificateScan" accept=".pdf" class="mt-1 block w-full text-[10px] file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-[#0d3a37]/10 file:text-[#0d3a37]" />
                                </div>
                            </div>
                            <!-- Professional -->
                            <div class="border-b pb-4">
                                <h4 class="text-[10px] font-black uppercase text-[#0d3a37]/80 mb-2">Professional (B.Ed/M.Ed)</h4>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="bedResult" x-model="formData.bedResult" placeholder="B.Ed Result" class="border p-2 rounded text-base" />
                                    <input type="text" name="medResult" x-model="formData.medResult" placeholder="M.Ed Result" class="border p-2 rounded text-base" />
                                </div>
                                <div class="mt-2">
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Documents (PDF)</label>
                                    <p class="text-[9px] text-gray-400 mb-1">Upload B.Ed / M.Ed Certificate (Combined PDF)</p>
                                    <input type="file" name="bedCertificateScan" accept=".pdf" class="mt-1 block w-full text-[10px] file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-[#0d3a37]/10 file:text-[#0d3a37]" />
                                </div>
                            </div>
                            <!-- Others -->
                            <div>
                                <h4 class="text-[10px] font-black uppercase text-[#0d3a37]/80 mb-2">Other Qualification</h4>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="othersExam" x-model="formData.othersExam" placeholder="Exam Name" class="border p-2 rounded text-base" />
                                    <input type="text" name="othersExamResult" x-model="formData.othersExamResult" placeholder="Result" class="border p-2 rounded text-base" />
                                </div>
                                <div class="mt-2">
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Documents (PDF)</label>
                                    <p class="text-[9px] text-gray-400 mb-1">Upload Certificate / Document (Combined PDF)</p>
                                    <input type="file" name="othersExamDocument" accept=".pdf" class="mt-1 block w-full text-[10px] file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-[#0d3a37]/10 file:text-[#0d3a37]" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 5: Experience -->
                <div x-show="currentStep === 5" class="relative mt-3" x-cloak>
                    <div class="absolute top-[-12px] left-4 text-[10px] font-bold uppercase text-gray-100 bg-[rgb(20,89,84)] px-2 py-1">Step 5: Experience</div>
                    <div class="space-y-6 border border-[rgb(20,89,84)] p-6 pt-8 text-sm">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-500">Institution Type</label>
                                <select name="institutionType" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg" x-model="formData.institutionType">
                                    <option value="">Select</option>
                                    <option value="School">School</option>
                                    <option value="College">College</option>
                                    <option value="Madrasah">Madrasah</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-500">Subject (Recruitment)</label>
                                <input name="subject" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg" x-model="formData.subject" />
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-500">SSC Subject Teacher?</label>
                                <select name="sscSubjectTeacher" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg" x-model="formData.sscSubjectTeacher">
                                    <option value="">Select</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-gray-500">HSC Subject Teacher?</label>
                                <select name="hscSubjectTeacher" class="mt-1 w-full border border-gray-300 rounded px-3 py-3 text-lg" x-model="formData.hscSubjectTeacher">
                                    <option value="">Select</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                            <div class="md:col-span-2 border-t pt-4">
                                <label class="text-[10px] font-black uppercase text-[#0d3a37]/80">Previous Institution Details</label>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                                     <input type="text" name="previousInstitution" x-model="formData.previousInstitution" placeholder="Previous Institution Name" class="border border-gray-300 p-3 rounded text-lg" />
                                     <input type="text" name="previousDesignation" x-model="formData.previousDesignation" placeholder="Designation" class="border border-gray-300 p-3 rounded text-lg" />
                                     <div>
                                         <label class="text-xs uppercase font-bold text-gray-400">Join Date</label>
                                         <input type="date" name="previousJoinDate" x-model="formData.previousJoinDate" class="w-full border border-gray-300 p-2 rounded text-base" />
                                     </div>
                                     <div>
                                         <label class="text-xs uppercase font-bold text-gray-400">Relieve Date</label>
                                         <input type="date" name="previousRelieveDate" x-model="formData.previousRelieveDate" class="w-full border border-gray-300 p-2 rounded text-base" />
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <label class="text-[10px] font-bold uppercase text-gray-500">Experience Certificate (PDF)</label>
                                    <input type="file" name="experienceCertificateScan" accept=".pdf" class="mt-1 block w-full text-[10px] file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-[#0d3a37]/10 file:text-[#0d3a37]" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Navigation Buttons -->
            <div class="px-6 py-4 flex gap-2 justify-between border-t border-gray-200 bg-gray-50 rounded-b-lg no-print">
                <div>
                    <button type="button" x-show="currentStep > 1" class="px-6 py-2 rounded border border-gray-300 text-[#0d3a37] bg-white hover:bg-[#0d3a37] hover:text-white font-bold text-sm uppercase" @click="prevStep()">Previous</button>
                </div>
                <div class="ml-auto flex gap-2">
                    <button type="button" x-show="currentStep < steps.length" class="px-10 py-2 rounded bg-[#0d3a37] text-white shadow-md hover:bg-[rgb(20,89,84)] font-bold text-sm uppercase transition transform hover:scale-105" @click="nextStep()">Next Step</button>
                    <button type="button" x-show="currentStep === steps.length" class="px-10 py-2 rounded bg-[#0d3a37] text-white shadow-md hover:bg-[rgb(20,89,84)] font-bold text-sm uppercase transition transform hover:scale-105" :disabled="submitting" x-text="submitting ? 'Submitting...' : 'SUBMIT & DOWNLOAD PDF'" @click="submitAndDownload()"></button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function teacherMultiStepForm() {
    return {
        currentStep: 1,
        showErrors: false,
        errors: {},
        submitting: false,
        formData: {
            teacherName: '', teacherNameBangla: '', mobile: '', email: '',
            fatherName: '', motherName: '', religion: '', bloodGroup: '', dob: '', nid: '',
            presentAddress: '', upazilaThana: '', zillaPostOffice: '',
            photoPreview: 'https://placehold.co/150x150',
            // SSC - auto-filled exam type
            sscExamType: 'SSC', sscBoard: '', sscYear: '', sscResult: '', sscRegistrationNo: '',
            // HSC - auto-filled exam type
            hscExamType: 'HSC', hsceBoard: '', hscYear: '', hscResult: '', hscRegistrationNo: '',
            // Higher Education
            graduationExamType: '', graduationSubject: '', graduationResult: '', graduationYear: '',
            mastersExamType: '', mastersResult: '', mastersYear: '',
            bedResult: '', medResult: '', othersExam: '', othersExamResult: '',
            // Experience
            institutionType: '', subject: '', department: '', program: '',
            sscSubjectTeacher: '', hscSubjectTeacher: '',
            previousInstitution: '', previousDesignation: '', previousJoinDate: '', previousRelieveDate: ''
        },
        steps: ['Personal', 'Address', 'SSC/HSC', 'Higher Ed', 'Experience'],
        bloodGroups: ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
        boards: ['Barishal','Chittagong','Comilla','Dhaka','Jessore','Mymensingh','Rajshahi','Sylhet','Dinajpur','Madrasah','BOU','Technical'],
        teacherYears: Array.from({length: 45}, (_, i) => String(1980 + i)),
        
        handleFileChange(e, field) {
            const f = e.target.files[0];
            if (!f) return;
            const reader = new FileReader();
            reader.onload = () => {
                if (field === 'photo') this.formData.photoPreview = reader.result;
            };
            reader.readAsDataURL(f);
        },
        validateCurrentStep() {
            this.errors = {};
            if (this.currentStep === 1) {
                if (!this.formData.teacherName) this.errors.teacherName = 'Name is required';
                if (!this.formData.mobile) this.errors.mobile = 'Mobile number is required';
            }
            return Object.keys(this.errors).length === 0;
        },
        nextStep() {
            if (this.validateCurrentStep()) {
                this.currentStep++;
                this.showErrors = false;
                window.scrollTo({top: 0, behavior: 'smooth'});
            } else {
                this.showErrors = true;
                window.scrollTo({top: 0, behavior: 'smooth'});
            }
        },
        prevStep() {
            this.currentStep--;
            this.showErrors = false;
            window.scrollTo({top: 0, behavior: 'smooth'});
        },
        async submitAndDownload() {
            if (this.submitting) return;
            this.submitting = true;

            try {
                const formElement = document.getElementById('teacher-application-form');
                const formDataObj = new FormData(formElement);

                console.log('Submitting teacher application via AJAX...');

                const response = await fetch(formElement.action, {
                    method: 'POST',
                    body: formDataObj,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    }
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message || 'Submission failed');
                }

                const result = await response.json();
                console.log('Teacher application submitted:', result);

                // Update formData with server response
                this.formData.pinCode = result.pinCode;
                this.formData.applicationCode = result.applicationCode;

                // Download PDF
                await this.downloadPdf();

                alert('Application submitted successfully! PIN: ' + result.pinCode);
                window.location.reload();

            } catch (error) {
                console.error('Submission Error:', error);
                alert('Error: ' + error.message);
                this.errors = { submission: error.message };
                this.showErrors = true;
            } finally {
                this.submitting = false;
            }
        },
        async downloadPdf() {
            await generateTeacherApplicationPdf(this.formData);
        }
    }
}
</script>

<style>
[x-cloak] { display: none !important; }
@media print { 
    .no-print { display: none !important; }
    body { font-size: 10px; }
    #preview-content { border: none !important; box-shadow: none !important; padding: 0 !important; }
    table { page-break-inside: avoid; }
}
</style>
@endsection
