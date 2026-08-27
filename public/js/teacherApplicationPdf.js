/**
 * Teacher Application PDF Generator
 * Black & White professional design - no background colors
 * Uses jsPDF + Bornomala font
 */

async function generateTeacherApplicationPdf(formData) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('p', 'mm', 'a4');
    await loadTeacherBornomalaFont(doc);

    const pw = 210, ph = 297;
    const M = 10;
    const W = pw - M * 2;
    const fd = formData;
    let y = M;
    let page = 1;

    function setFont(style, size) {
        doc.setFont('Bornomala', style || 'normal');
        doc.setFontSize(size || 10);
    }

    function checkPage(need) {
        if (y + (need || 30) > ph - 20) {
            doc.addPage();
            page++;
            y = M;
            drawWatermark();
        }
    }

    function drawWatermark() {
        doc.setFontSize(42);
        doc.setTextColor(235, 235, 235);
        doc.setFont('Bornomala', 'bold');
        const wm = 'HTDC';
        for (let wy = 80; wy < ph; wy += 80) {
            for (let wx = 20; wx < pw; wx += 100) {
                doc.text(wm, wx, wy, { angle: 35 });
            }
        }
        doc.setFontSize(10);
        doc.setTextColor(0, 0, 0);
    }

    function sectionHeader(title) {
        checkPage(14);
        y += 3;
        doc.setDrawColor(0, 0, 0);
        doc.setLineWidth(0.6);
        doc.line(M, y, pw - M, y);
        y += 1;
        setFont('bold', 10);
        doc.setTextColor(0, 0, 0);
        doc.text(title, M, y + 4);
        y += 7;
        doc.setLineWidth(0.3);
        doc.line(M, y, pw - M, y);
        y += 2;
    }

    function fieldRow(fields) {
        checkPage(10);
        const colW = W / fields.length;
        fields.forEach((f, i) => {
            const x = M + 2 + i * colW;
            setFont('normal', 7);
            doc.setTextColor(120, 120, 120);
            doc.text(f[0], x, y);

            setFont('bold', 9);
            doc.setTextColor(0, 0, 0);
            let val = String(f[1] || '').trim();
            if (hasTeacherBangla(val)) {
                renderTeacherBanglaText(doc, val, x, y, 9, 'bold');
            } else {
                doc.text(val || '-', x, y + 4);
            }
        });
        y += 8;
    }

    function thinLine() {
        doc.setDrawColor(200, 200, 200);
        doc.setLineWidth(0.15);
        doc.line(M, y, pw - M, y);
        y += 1;
    }

    // ===== Watermark on first page =====
    drawWatermark();

    // ===== HEADER: Black border box =====
    doc.setDrawColor(0, 0, 0);
    doc.setLineWidth(0.8);
    doc.roundedRect(M, M, W, 28, 1, 1, 'S');

    // Logo (left)
    try {
        const logoResp = await fetch('/images/logo.svg');
        if (logoResp.ok) {
            const logoBlob = await logoResp.blob();
            const logoUrl = await new Promise(r => {
                const reader = new FileReader();
                reader.onloadend = () => r(reader.result);
                reader.readAsDataURL(logoBlob);
            });
            doc.addImage(logoUrl, 'SVG', M + 3, M + 2, 18, 24);
        }
    } catch (e) {}

    // College Name
    setFont('bold', 14);
    doc.setTextColor(0, 0, 0);
    doc.text('HAZERA-TAJU DEGREE COLLEGE', pw / 2, M + 10, { align: 'center' });
    setFont('normal', 8);
    doc.text('B.Sc Chattar, Chandgaon, Chattogram', pw / 2, M + 15, { align: 'center' });
    setFont('bold', 10);
    doc.text('Teacher Recruitment Application Form', pw / 2, M + 22, { align: 'center' });

    // Photo (right)
    if (fd.photoPreview && fd.photoPreview.startsWith('data:image')) {
        try {
            doc.addImage(fd.photoPreview, 'JPEG', pw - M - 24, M + 2, 21, 24);
            doc.setDrawColor(0, 0, 0);
            doc.setLineWidth(0.3);
            doc.rect(pw - M - 24, M + 2, 21, 24);
        } catch (e) {}
    }

    y = M + 32;

    // Application Code row
    doc.setDrawColor(0, 0, 0);
    doc.setLineWidth(0.3);
    doc.line(M, y, pw - M, y);
    y += 1;
    setFont('bold', 9);
    doc.setTextColor(0, 0, 0);
    doc.text('Application Code:', M + 2, y + 4);
    doc.text(fd.applicationCode || fd.pinCode || 'N/A', M + 38, y + 4);
    setFont('normal', 8);
    doc.setTextColor(100, 100, 100);
    doc.text('Date: ' + (fd.created_at || new Date().toLocaleDateString('en-BD')), pw - M - 50, y + 4);
    y += 6;
    doc.setLineWidth(0.3);
    doc.line(M, y, pw - M, y);
    y += 3;

    // 1. Personal Information
    sectionHeader('1. Personal Information');
    fieldRow([
        ['Name (English)', fd.teacherName],
        ['Name (Bangla)', fd.teacherNameBangla],
    ]);
    fieldRow([
        ['Mobile', fd.mobile],
        ['Email', fd.email],
    ]);
    fieldRow([
        ["Father's Name", fd.fatherName],
        ["Mother's Name", fd.motherName],
    ]);
    fieldRow([
        ['Religion', fd.religion],
        ['Blood Group', fd.bloodGroup],
    ]);
    fieldRow([
        ['Date of Birth', fd.dob],
        ['National ID (NID)', fd.nid],
    ]);
    thinLine();

    // 2. Address
    sectionHeader('2. Address');
    fieldRow([
        ['Present Address', fd.presentAddress],
    ]);
    fieldRow([
        ['Upazila/Thana', fd.upazilaThana],
        ['District/Post Office', fd.zillaPostOffice],
    ]);
    thinLine();

    // 3. SSC/HSC Education
    sectionHeader('3. SSC / HSC Education');

    setFont('bold', 8);
    doc.setTextColor(0, 0, 0);
    doc.text('SSC / Equivalent', M + 2, y + 3);
    y += 5;
    fieldRow([
        ['Board', fd.sscBoard],
        ['Year', fd.sscYear],
        ['Result/GPA', fd.sscResult],
        ['Reg. No', fd.sscRegistrationNo],
    ]);
    thinLine();

    setFont('bold', 8);
    doc.text('HSC / Equivalent', M + 2, y + 3);
    y += 5;
    fieldRow([
        ['Board', fd.hsceBoard],
        ['Year', fd.hscYear],
        ['Result/GPA', fd.hscResult],
        ['Reg. No', fd.hscRegistrationNo],
    ]);
    thinLine();

    // 4. Higher Education
    sectionHeader('4. Higher Education');

    setFont('bold', 8);
    doc.text('Graduation (Honours/Degree)', M + 2, y + 3);
    y += 5;
    fieldRow([
        ['Exam Type', fd.graduationExamType],
        ['Subject', fd.graduationSubject],
    ]);
    fieldRow([
        ['Result', fd.graduationResult],
        ['Year', fd.graduationYear],
    ]);
    thinLine();

    setFont('bold', 8);
    doc.text('Masters', M + 2, y + 3);
    y += 5;
    fieldRow([
        ['Exam Type', fd.mastersExamType],
        ['Result', fd.mastersResult],
        ['Year', fd.mastersYear],
    ]);
    thinLine();

    setFont('bold', 8);
    doc.text('Professional (B.Ed / M.Ed)', M + 2, y + 3);
    y += 5;
    fieldRow([
        ['B.Ed Result', fd.bedResult],
        ['M.Ed Result', fd.medResult],
    ]);
    thinLine();

    if (fd.othersExam || fd.othersExamResult) {
        setFont('bold', 8);
        doc.text('Other Qualification', M + 2, y + 3);
        y += 5;
        fieldRow([
            ['Exam Name', fd.othersExam],
            ['Result', fd.othersExamResult],
        ]);
        thinLine();
    }

    // 5. Experience & Recruitment
    sectionHeader('5. Experience & Recruitment');
    fieldRow([
        ['Institution Type', fd.institutionType],
        ['Recruitment Subject', fd.subject],
    ]);
    fieldRow([
        ['SSC Subject Teacher', fd.sscSubjectTeacher],
        ['HSC Subject Teacher', fd.hscSubjectTeacher],
    ]);
    thinLine();

    if (fd.previousInstitution || fd.previousDesignation) {
        setFont('bold', 8);
        doc.text('Previous Institution Details', M + 2, y + 3);
        y += 5;
        fieldRow([
            ['Institution', fd.previousInstitution],
            ['Designation', fd.previousDesignation],
        ]);
        fieldRow([
            ['Join Date', fd.previousJoinDate],
            ['Relieve Date', fd.previousRelieveDate || 'N/A (Current)'],
        ]);
        thinLine();
    }

    // Declaration
    checkPage(25);
    y += 4;
    doc.setDrawColor(0, 0, 0);
    doc.setLineWidth(0.3);
    doc.rect(M, y, W, 14);
    setFont('bold', 8);
    doc.setTextColor(0, 0, 0);
    doc.text('Declaration', M + 3, y + 4);
    setFont('normal', 7);
    doc.setTextColor(80, 80, 80);
    const declText = 'I hereby declare that all the information provided above is true and correct to the best of my knowledge. I understand that any false information may lead to disqualification of my application.';
    const splitDecl = doc.splitTextToSize(declText, W - 8);
    doc.text(splitDecl, M + 3, y + 8);
    y += 16;

    // Signatures
    y += 8;
    doc.setDrawColor(0, 0, 0);
    doc.setLineWidth(0.3);
    doc.line(M + 4, y, M + 55, y);
    doc.line(pw - M - 55, y, pw - M - 4, y);
    setFont('bold', 8);
    doc.setTextColor(0, 0, 0);
    doc.text("Applicant's Signature", M + 4, y + 4);
    doc.text("Principal's Signature", pw - M - 55, y + 4);
    setFont('normal', 7);
    doc.setTextColor(100, 100, 100);
    doc.text(fd.teacherName || '', M + 4, y + 8);
    doc.text('Hazera-Taju Degree College', pw - M - 55, y + 8);

    // Footer
    doc.setDrawColor(0, 0, 0);
    doc.setLineWidth(0.2);
    doc.line(M, ph - 12, pw - M, ph - 12);
    setFont('normal', 7);
    doc.setTextColor(120, 120, 120);
    doc.text('Hazera-Taju Degree College - Teacher Application', M, ph - 7);
    doc.text('Page ' + page, pw - M, ph - 7, { align: 'right' });

    // Save
    const filename = `Teacher_Application_${(fd.teacherName || 'Teacher').replace(/\s+/g, '_')}_${fd.applicationCode || fd.pinCode || '0000'}.pdf`;
    doc.save(filename);
}

// Font loader
async function loadTeacherBornomalaFont(doc) {
    try {
        const resp = await fetch('/fonts/Bornomala/Bornomala-Regular.ttf');
        if (resp.ok) {
            const buffer = await resp.arrayBuffer();
            const bytes = new Uint8Array(buffer);
            let binary = '';
            for (let i = 0; i < bytes.length; i++) binary += String.fromCharCode(bytes[i]);
            const base64 = btoa(binary);
            doc.addFileToVFS('Bornomala-Regular.ttf', base64);
            doc.addFont('Bornomala-Regular.ttf', 'Bornomala', 'normal');
        }
        const boldResp = await fetch('/fonts/Bornomala/Bornomala-Bold.ttf');
        if (boldResp.ok) {
            const buffer = await boldResp.arrayBuffer();
            const bytes = new Uint8Array(buffer);
            let binary = '';
            for (let i = 0; i < bytes.length; i++) binary += String.fromCharCode(bytes[i]);
            const base64 = btoa(binary);
            doc.addFileToVFS('Bornomala-Bold.ttf', base64);
            doc.addFont('Bornomala-Bold.ttf', 'Bornomala', 'bold');
        }
    } catch (e) {
        console.warn('Bornomala font load failed:', e.message);
    }
}

function hasTeacherBangla(text) {
    return /[\u0980-\u09FF]/.test(text || '');
}

function renderTeacherBanglaText(doc, text, x, y, fontSize, fontWeight) {
    const scale = 1.2;
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    const font = (fontWeight || 'bold') + ' ' + (fontSize * scale) + 'px "Noto Sans Bengali", "SolaimanLipi", "Kalpurush", sans-serif';
    ctx.font = font;
    const metrics = ctx.measureText(text);
    const textWidth = Math.ceil(metrics.width) + 4;
    const textHeight = (fontSize * scale) + 6;
    canvas.width = textWidth;
    canvas.height = textHeight;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.font = font;
    ctx.fillStyle = '#000000';
    ctx.textBaseline = 'top';
    ctx.fillText(text, 2, 3);
    const dataUrl = canvas.toDataURL('image/png');
    const w = textWidth / scale;
    const h = textHeight / scale;
    doc.addImage(dataUrl, 'PNG', x, y - h + 1, w, h);
}
