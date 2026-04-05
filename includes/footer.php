<div
  style="text-align:center; padding: 25px; color:#94a3b8; font-size:0.85rem; margin-top: 50px; border-top:1px solid #e2e8f0;">
  &copy; 2026 Meritroot Academy. Secure Admin Portal. All rights reserved.
</div>

<script>
  function showYear(yr) {
    document.querySelectorAll('.year-panel').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.yr-btn').forEach(btn => {
      btn.style.background = 'white';
      btn.style.color = 'var(--navy)';
      btn.style.borderColor = '#e2e8f0';
    });
    document.getElementById('year-' + yr).style.display = 'block';
    const active = document.getElementById('yr-' + yr);
    active.style.background = 'var(--navy)';
    active.style.color = 'var(--gold-light)';
    active.style.borderColor = 'var(--gold)';
  }

  function toggleSidebar() {
    const sb = document.querySelector('.sidebar');
    if (sb.style.display === 'none') {
      sb.style.display = 'block';
    } else {
      sb.style.display = 'none';
    }
  }

  function showTab(id) {
    document.querySelectorAll('.tab-section').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
    document.getElementById('tab-' + id).classList.add('active');
    event.currentTarget.classList.add('active');
  }

  function toggleFaq(item) {
    item.classList.toggle('open');
  }

  // ---- LOGIN LOGIC ----
  const VALID_USER = 'meritroot';
  const VALID_PASS = 'Root@22012024';
  const SESSION_KEY = 'mr_crm_auth';

  function checkSession() {
    const stored = sessionStorage.getItem(SESSION_KEY);
    if (stored === 'granted') {
      document.getElementById('login-overlay').classList.add('hidden');
    }
  }

  function doLogin() {
    const u = document.getElementById('login-user').value.trim();
    const p = document.getElementById('login-pass').value;
    const err = document.getElementById('login-error');
    if (u === VALID_USER && p === VALID_PASS) {
      sessionStorage.setItem(SESSION_KEY, 'granted');
      document.getElementById('login-overlay').classList.add('hidden');
      err.classList.remove('show');
    } else {
      err.classList.add('show');
      document.getElementById('login-pass').value = '';
      document.getElementById('login-pass').focus();
      document.getElementById('login-overlay').querySelector('.login-box').style.animation = 'none';
      setTimeout(() => { document.getElementById('login-overlay').querySelector('.login-box').style.animation = ''; }, 10);
    }
  }

  function togglePw() {
    const f = document.getElementById('login-pass');
    f.type = f.type === 'password' ? 'text' : 'password';
  }


  // ---- MARKETING RESOURCE FUNCTIONS ----
  function copyText(text) {
    navigator.clipboard.writeText(text).then(() => showToast());
  }

  function copyLink(url) {
    navigator.clipboard.writeText(url).then(() => showToast());
  }

  function copyMsg(id) {
    const el = document.getElementById(id);
    const text = el ? el.innerText : '';
    navigator.clipboard.writeText(text).then(() => {
      showToast();
      const btn = el.previousElementSibling?.querySelector('.copy-msg-btn');
      if (btn) { btn.textContent = '✅ Copied!'; btn.classList.add('copied'); setTimeout(() => { btn.textContent = '📋 Copy Message'; btn.classList.remove('copied'); }, 2000); }
    });
  }

  function showToast() {
    const t = document.getElementById('copy-toast');
    if (!t) return;
    t.style.display = 'block';
    setTimeout(() => { t.style.display = 'none'; }, 2000);
  }

  function openVideoModal(url, title) {
    const modal = document.getElementById('video-modal');
    const iframe = document.getElementById('video-modal-iframe');
    const titleEl = document.getElementById('video-modal-title');
    if (!modal) return;
    // Convert YouTube watch link to embed
    let embedUrl = url.replace('watch?v=', 'embed/').replace('youtu.be/', 'youtube.com/embed/');
    iframe.src = embedUrl + '?autoplay=1';
    if (titleEl) titleEl.textContent = '▶ ' + title;
    modal.style.display = 'flex';
  }

  function closeVideoModal() {
    const modal = document.getElementById('video-modal');
    const iframe = document.getElementById('video-modal-iframe');
    if (modal) modal.style.display = 'none';
    if (iframe) iframe.src = '';
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeVideoModal();
  });

  // Run on load
  checkSession();

  // ---- REGISTRATION FORM FUNCTIONS ----
  function getFormData() {
    return {
      registration_id: 'MR-' + Date.now(),
      submitted_on: new Date().toLocaleString('en-IN'),
      student: {
        name: document.getElementById('f-name').value,
        dob: document.getElementById('f-dob').value,
        gender: document.getElementById('f-gender').value,
        current_class: document.getElementById('f-class').value,
        school: document.getElementById('f-school').value,
        board: document.getElementById('f-board').value,
        last_score: document.getElementById('f-score').value,
        aadhar: document.getElementById('f-aadhar').value,
      },
      program: {
        target_exam: document.getElementById('f-exam').value,
        program_type: document.getElementById('f-program').value,
        batch_time: document.getElementById('f-batch').value,
        hostel: document.getElementById('f-hostel').value,
        transport: document.getElementById('f-transport').value,
        referral_source: document.getElementById('f-source').value,
      },
      contact: {
        student_mobile: document.getElementById('f-smobile').value,
        student_email: document.getElementById('f-email').value,
        father_name: document.getElementById('f-father').value,
        father_mobile: document.getElementById('f-fmobile').value,
        mother_name: document.getElementById('f-mother').value,
        mother_mobile: document.getElementById('f-mmobile').value,
        address: document.getElementById('f-address').value,
      },
      admin_name: document.getElementById('f-admin-name').value,
      registration_date: document.getElementById('f-regdate').value,
      declarations: {
        info_correct: document.getElementById('f-decl1').checked,
        rules_agreed: document.getElementById('f-decl2').checked,
        fee_noted: document.getElementById('f-decl3').checked,
      }
    };
  }

  function validateForm() {
    const required = ['f-name', 'f-dob', 'f-gender', 'f-class', 'f-board', 'f-exam', 'f-program', 'f-smobile', 'f-father', 'f-fmobile', 'f-address'];
    for (let id of required) {
      if (!document.getElementById(id).value.trim()) return false;
    }
    if (!document.getElementById('f-decl1').checked || !document.getElementById('f-decl2').checked) return false;
    return true;
  }

  function submitForm() {
    document.getElementById('form-success').style.display = 'none';
    document.getElementById('form-error').style.display = 'none';
    if (!validateForm()) {
      document.getElementById('form-error').style.display = 'block';
      document.getElementById('form-error').scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }
    const data = getFormData();
    downloadJSONFile(data);
    document.getElementById('form-success').style.display = 'block';
    document.getElementById('form-success').scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  function downloadJSON() {
    const data = getFormData();
    downloadJSONFile(data);
  }

  function downloadJSONFile(data) {
    const json = JSON.stringify(data, null, 2);
    const blob = new Blob([json], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'meritroot_registration_' + (data.student.name.replace(/\s+/g, '_') || 'student') + '_' + Date.now() + '.json';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
  }

  function printForm() {
    document.body.classList.remove('printing-receipt');
    window.print();
  }

  function printBlankForm() {
    document.body.classList.add('printing-blank-form');
    window.print();
    setTimeout(() => {
      document.body.classList.remove('printing-blank-form');
    }, 1000);
  }

  // ---- RECEIPT GENERATOR FUNCTIONS ----
  function generateReceiptNo() {
    const lastId = localStorage.getItem('mr_last_receipt_id') || 1000;
    const nextId = parseInt(lastId) + 1;
    localStorage.setItem('mr_last_receipt_id', nextId);
    return 'MR-RCP-' + nextId;
  }

  function initReceipt() {
    document.getElementById('r-no').value = generateReceiptNo();
    document.getElementById('r-date').value = new Date().toISOString().split('T')[0];
  }

  function previewReceipt() {
    if (!validateReceipt()) return;
    populateReceipt();
    // Temporarily show for preview
    const printArea = document.getElementById('receipt-print-area');
    printArea.style.display = 'block';
    printArea.scrollIntoView({ behavior: 'smooth' });
  }

  function validateReceipt() {
    const name = document.getElementById('r-name').value.trim();
    const amount = document.getElementById('r-amount').value.trim();
    const program = document.getElementById('r-program').value;
    if (!name || !amount || !program) {
      alert('Please fill at least Student Name, Amount and Program.');
      return false;
    }
    return true;
  }

  function populateReceipt() {
    document.getElementById('pr-no').textContent = document.getElementById('r-no').value;

    const dateVal = document.getElementById('r-date').value;
    const formattedDate = dateVal ? new Date(dateVal).toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' }) : '-';
    document.getElementById('pr-date').textContent = formattedDate;

    document.getElementById('pr-student').textContent = document.getElementById('r-name').value;
    const father = document.getElementById('r-father').value;
    document.getElementById('pr-father-wrap').style.display = father ? 'block' : 'none';
    document.getElementById('pr-father').textContent = father;

    document.getElementById('pr-program').textContent = document.getElementById('r-program').value;
    document.getElementById('pr-amount').textContent = parseFloat(document.getElementById('r-amount').value).toLocaleString('en-IN');
    document.getElementById('pr-total').textContent = parseFloat(document.getElementById('r-amount').value).toLocaleString('en-IN');
    document.getElementById('pr-mode').textContent = document.getElementById('r-mode').value;
    document.getElementById('pr-txn').textContent = document.getElementById('r-txn').value || 'N/A';
  }

  function printReceipt() {
    if (!validateReceipt()) return;
    populateReceipt();
    document.body.classList.add('printing-receipt');
    window.print();
    // Reset after 1s
    setTimeout(() => {
      document.body.classList.remove('printing-receipt');
      // Generate new ID for next use
      document.getElementById('r-no').value = generateReceiptNo();
    }, 1000);
  }

  function previewSimpleReceipt() {
    populateSimpleReceipt();
    const printArea = document.getElementById('receipt-print-simple');
    printArea.style.display = 'block';
    printArea.scrollIntoView({ behavior: 'smooth' });
  }

  function populateSimpleReceipt() {
    // S.N. and Date are intentionally left blank per user request
    document.getElementById('prs-no').textContent = '';
    document.getElementById('prs-date').textContent = '';
    
    // basic info
    document.getElementById('prs-name').textContent = document.getElementById('r-name').value;
    document.getElementById('prs-course').textContent = document.getElementById('r-program').value;
    
    // amount
    const amtInput = document.getElementById('r-amount').value;
    const amt = amtInput ? parseFloat(amtInput).toLocaleString('en-IN') : '';
    document.getElementById('prs-month-fee').textContent = amt;
    document.getElementById('prs-total-box').textContent = amt;
  }

  function printSimpleReceipt() {
    populateSimpleReceipt();
    document.body.classList.add('printing-simple-receipt');
    window.print();
    setTimeout(() => {
      document.body.classList.remove('printing-simple-receipt');
      document.getElementById('r-no').value = generateReceiptNo();
    }, 1000);
  }

  function clearForm() {
    const inputs = document.querySelectorAll('#registration-form-area input, #registration-form-area select, #registration-form-area textarea');
    inputs.forEach(el => {
      if (el.type === 'checkbox') el.checked = false;
      else el.value = '';
    });
    document.getElementById('form-success').style.display = 'none';
    document.getElementById('form-error').style.display = 'none';
  }

  function calculateGST() { }

  // Auto-fill today's date in registration date and init receipt
  window.addEventListener('load', function () {
    checkSession();
    const rd = document.getElementById('f-regdate');
    if (rd) rd.value = new Date().toISOString().split('T')[0];
    initReceipt();
  });


</script>
<!-- PRINTABLE RECEIPT TEMPLATE (Hidden by default) -->
<div id="receipt-print-area" style="display:none; padding: 40px; background: white; width: 100%;">
  <!-- Template Content here... -->
  <div
    style="width: 800px; margin: 0 auto; outline: 1px solid #e2e8f0; padding: 40px; background: white; font-family: 'DM Sans', sans-serif; color: #0A1628; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
    <!-- [Template Content] -->
    <div
      style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #C8960C; padding-bottom: 20px; margin-bottom: 20px;">
      <div style="flex-shrink: 0;">
        <img src="logo.svg" alt="Meritroot logo" style="height: 48px; width: auto;">
      </div>
      <div style="text-align: right; padding-left: 15px;">
        <div
          style="font-family: 'Inter', sans-serif; font-size: 1.3rem; font-weight: 900; color: #0A1628; margin-bottom: 4px; letter-spacing: 0.02em; white-space: nowrap;">
          www.meritroot.in <span style="color:#cbd5e1; margin:0 6px;">|</span> +91 74174 54936
        </div>
        <div
          style="font-family: 'Inter', sans-serif; font-size: 0.75rem; font-weight: 600; color: #475569; white-space: nowrap;">
          GSTIN: <span style="color:#0A1628; font-weight:700;">05AARCM7088C1Z5</span>
          <span style="color:#cbd5e1; margin:0 4px;">|</span>
          CIN: <span style="color:#0A1628; font-weight:700;">U85306UT2024PTC016793</span>
        </div>
      </div>
    </div>

    <div
      style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px; border-bottom: 1px solid #f1f5f9; padding-bottom: 15px;">
      <div style="font-size: 0.8rem; color: #64748b; line-height: 1.6;">
        <strong>Campus Address:</strong> 1st Floor, Shree Krishna Arcade, Chakrata Road, Sudhowala, Dehradun,
        Uttarakhand - 248015<br>
        <strong>Contact:</strong> +91 74174 54936 | <strong>Email:</strong> info@meritroot.in | <strong>Web:</strong>
        www.meritroot.in
      </div>
      <div style="text-align: right;">
        <div style="font-size: 1.4rem; font-weight: 900; color: #C8960C; margin-bottom: 5px; letter-spacing: 0.05em;">
          FEES RECEIPT
        </div>
        <div style="font-size: 0.85rem; font-weight: 700; color: #0A1628;">
          Receipt No: <span id="pr-no">MR-RCP-0001</span>
        </div>
        <div style="font-size: 0.85rem; color: #64748b;">
          Date: <span id="pr-date">28 Feb 2026</span>
        </div>
      </div>
    </div>
    <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 40px; margin-bottom: 40px;">
      <div style="background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #edf2f7;">
        <div
          style="font-size: 0.72rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; margin-bottom: 12px; letter-spacing: 0.05em;">
          Student Particulars</div>
        <div style="font-size: 1.2rem; font-weight: 800; color: #0A1628; margin-bottom: 6px;" id="pr-student">John Doe
        </div>
        <div style="font-size: 0.9rem; color: #475569;" id="pr-father-wrap">S/o / D/o: <strong id="pr-father"
            style="color: #0A1628;">Mr. Smith</strong></div>
      </div>
      <div style="padding: 10px 0;">
        <div
          style="font-size: 0.72rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; margin-bottom: 12px; letter-spacing: 0.05em; text-align: right;">
          Enrolled For</div>
        <div style="font-size: 1.1rem; font-weight: 800; color: #0A1628; text-align: right; line-height: 1.3;"
          id="pr-program">Two-Year JEE CLP (Class 11-12)</div>
        <div style="font-size: 0.8rem; color: #C8960C; text-align: right; margin-top: 5px; font-weight: 700;">Academic
          Session 2025-26</div>
      </div>
    </div>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 40px;">
      <thead>
        <tr style="background: #0A1628; color: white;">
          <th
            style="padding: 14px 20px; text-align: left; font-size: 0.8rem; font-weight: 700; border-radius: 8px 0 0 8px;">
            Transaction Particulars</th>
          <th
            style="padding: 14px 20px; text-align: right; font-size: 0.8rem; font-weight: 700; border-radius: 0 8px 8px 0;">
            Amount (INR)</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="padding: 25px 20px; border-bottom: 1px solid #f1f5f9;">
            <div style="font-weight: 700; font-size: 1rem; color: #0A1628;">Course Fee / Registration Installment
            </div>
            <div style="display: flex; gap: 20px; margin-top: 8px;">
              <div style="font-size: 0.82rem; color: #64748b;">Mode: <strong style="color: #475569;"
                  id="pr-mode">Cash</strong></div>
              <div style="font-size: 0.82rem; color: #64748b;">Ref/Txn ID: <strong style="color: #475569;"
                  id="pr-txn">N/A</strong></div>
            </div>
          </td>
          <td
            style="padding: 25px 20px; text-align: right; font-weight: 800; font-size: 1.2rem; color: #0A1628; border-bottom: 1px solid #f1f5f9;">
            ₹ <span id="pr-amount">0.00</span></td>
        </tr>
        <tr style="background: #fdf6e3;">
          <td style="padding: 20px; text-align: right; font-weight: 800; font-size: 1.1rem; color: #1a1a1a;">Total
            Paid Amount</td>
          <td style="padding: 20px; text-align: right; font-weight: 900; font-size: 1.5rem; color: #C8960C;">₹ <span
              id="pr-total">0.00</span></td>
        </tr>
      </tbody>
    </table>
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 40px;">
      <div
        style="font-size: 0.8rem; color: #64748b; max-width: 480px; background: #fafafa; padding: 15px; border-radius: 8px;">
        <div
          style="font-weight: 800; color: #0A1628; margin-bottom: 6px; text-transform: uppercase; font-size: 0.72rem; letter-spacing: 0.05em;">
          Terms & Regulatory Information:</div>
        <ul style="padding-left: 15px; margin: 0; line-height: 1.6;">
          <li>All fees paid are non-refundable and non-transferable under any circumstances.</li>
          <li>This is a computer-processed acknowledgement and does not require a physical signature.</li>
          <li>GST @ 18% is included in the base fee as per Government notification.</li>
        </ul>
      </div>
      <div style="text-align: center; margin-bottom: 10px;">
        <div
          style="width: 220px; border-top: 2px solid #C8960C; padding-top: 8px; font-weight: 800; font-size: 0.85rem; color: #0A1628;">
          Authorized Signatory</div>
        <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 2px; text-transform: uppercase;">Meritroot Academy,
          Dehradun</div>
      </div>
    </div>
  </div>
  <div class="no-print" style="text-align: center; margin-top: 30px;">
    <button onclick="document.getElementById('receipt-print-area').style.display='none'"
      style="background: #64748b; color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer;">Close
      Preview</button>
  </div>
</div>

<!-- PRINTABLE SIMPLE RECEIPT TEMPLATE (Hidden by default) -->
<div id="receipt-print-simple" style="display:none; padding: 20px; background: white; width: 100%;">
  <div style="width: 780px; margin: 0 auto; border: 2px solid #222; border-radius: 12px; padding: 25px; background: white; font-family: Arial, sans-serif; color: #111;">
    
    <!-- HEADER -->
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #C8960C; padding-bottom: 15px; margin-bottom: 25px;">
      <div style="flex-shrink: 0;">
        <img src="logo.svg" alt="Meritroot logo" style="height: 50px; width: auto;">
      </div>
      <div style="text-align: right; padding-left: 15px;">
        <div style="font-family: 'Inter', sans-serif; font-size: 1.3rem; font-weight: 900; color: #0A1628; margin-bottom: 4px; letter-spacing: 0.02em; white-space: nowrap;">
          www.meritroot.in <span style="color:#cbd5e1; margin:0 6px;">|</span> +91 74174 54936
        </div>
        <div style="font-family: 'Inter', sans-serif; font-size: 0.75rem; font-weight: 600; color: #475569; white-space: nowrap;">
          GSTIN: <span style="color:#0A1628; font-weight:700;">05AARCM7088C1Z5</span>
          <span style="color:#cbd5e1; margin:0 4px;">|</span>
          CIN: <span style="color:#0A1628; font-weight:700;">U85306UT2024PTC016793</span>
        </div>
      </div>
    </div>

    <!-- STYLES FOR FIELDS -->
    <style>
      .sr-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 1.05rem; align-items: flex-end; }
      .sr-label { font-weight: 600; white-space: nowrap; margin-right: 8px; color: #222; }
      .sr-val { flex: 1; border-bottom: 1px solid #444; font-weight: bold; padding: 0 10px; min-height: 20px; color: #000; }
    </style>

    <!-- FIELDS -->
    <div class="sr-row">
      <div style="display: flex; width: 28%;">
        <div class="sr-label">S.N.</div>
        <div class="sr-val" id="prs-no"></div>
      </div>
      <div style="display: flex; width: 38%;">
        <div class="sr-label">Reg. No :</div>
        <div class="sr-val"></div>
      </div>
      <div style="display: flex; width: 28%;">
        <div class="sr-label">Date :</div>
        <div class="sr-val" id="prs-date"></div>
      </div>
    </div>

    <div class="sr-row">
      <div style="display: flex; width: 100%;">
        <div class="sr-label">Name :</div>
        <div class="sr-val" id="prs-name"></div>
      </div>
    </div>

    <div class="sr-row">
      <div style="display: flex; width: 40%;">
        <div class="sr-label">Class :</div>
        <div class="sr-val"></div>
      </div>
      <div style="display: flex; width: 55%;">
        <div class="sr-label">Course :</div>
        <div class="sr-val" style="font-size:0.9rem;" id="prs-course"></div>
      </div>
    </div>

    <div class="sr-row">
      <div style="display: flex; width: 100%;">
        <div class="sr-label">Admission Fee :</div>
        <div class="sr-val" id="prs-month-fee"></div>
      </div>
    </div>

    <div class="sr-row">
      <div style="display: flex; width: 100%;">
        <div class="sr-label">Remarks :</div>
        <div class="sr-val"></div>
      </div>
    </div>

    <!-- BOTTOM ROW -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 35px;">
      <div style="display: flex; align-items: center; border: 2px solid #222; border-radius: 6px; overflow: hidden; height: 42px; font-size: 1.2rem;">
        <div style="padding: 0 16px; font-weight: bold; background: #fff; border-right: 2px solid #222; height: 100%; display: flex; align-items: center; color: #000;">Rs.</div>
        <div id="prs-total-box" style="padding: 0 15px; width: 160px; font-weight: bold; background: white; display: flex; align-items: center; justify-content: center; height: 100%; color: #000;"></div>
      </div>
      <div style="font-size: 1.4rem; font-weight: bold; padding: 0 10px; color: #000;">RECEIPT FOR PAYMENT</div>
      <div style="border-top: 1px dotted #222; width: 160px; text-align: center; padding-top: 5px;">
        <div style="font-size: 0.95rem; font-style: italic; font-weight: 600; color: #222;">Signature</div>
      </div>
    </div>

    <!-- FOOTER NOTE -->
    <div style="margin-top: 15px; font-size: 0.8rem; color: #444; font-weight: bold;">
      All fees paid are non-refundable.
    </div>

  </div>
  <div class="no-print" style="text-align: center; margin-top: 30px;">
    <button onclick="document.getElementById('receipt-print-simple').style.display='none'"
      style="background: #64748b; color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer;">Close Preview</button>
  </div>
</div>

<!-- PRINTABLE BLANK ADMISSION FORM -->
<div id="blank-form-template" style="display:none; background: white; width: 100%;">
  <div style="width: 210mm; min-height: 297mm; margin: 0 auto; box-sizing: border-box; padding: 40px; background: white; font-family: Arial, sans-serif; color: #111; position: relative;">
    
    <!-- HEADER -->
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #C8960C; padding-bottom: 15px; margin-bottom: 30px;">
      <div style="flex-shrink: 0;">
        <img src="logo.svg" alt="Meritroot logo" style="height: 55px; width: auto;">
      </div>
      <div style="text-align: right; padding-left: 15px;">
        <div style="font-family: 'Inter', sans-serif; font-size: 1.3rem; font-weight: 900; color: #0A1628; margin-bottom: 4px; letter-spacing: 0.02em;">
          www.meritroot.in <span style="color:#cbd5e1; margin:0 6px;">|</span> +91 74174 54936
        </div>
        <div style="font-family: 'Inter', sans-serif; font-size: 0.8rem; font-weight: 600; color: #475569;">
          GSTIN: <span style="color:#0A1628; font-weight:700;">05AARCM7088C1Z5</span>
          <span style="color:#cbd5e1; margin:0 4px;">|</span>
          CIN: <span style="color:#0A1628; font-weight:700;">U85306UT2024PTC016793</span>
        </div>
      </div>
    </div>
    
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px;">
      <div style="width: 100px;"></div>
      <div style="text-align: center; font-size: 1.25rem; font-weight: bold; text-decoration: underline; text-transform: uppercase; color: #111; letter-spacing: 1px; flex: 1; white-space: nowrap;">
        ADMISSION CUM REGISTRATION FORM
      </div>
      <div style="width: 150px; text-align: right; font-size: 1.1rem; font-weight: bold;">
        Reg. No. <span style="display: inline-block; width: 80px; border-bottom: 1px dashed #333;"></span>
      </div>
    </div>
    
    <div style="display: flex; justify-content: space-between; margin-top: 20px;">
      <div style="flex: 1; padding-right: 30px;">
        <div style="margin-bottom: 25px; display: flex; align-items: flex-end;">
          <span style="font-size:1.1rem; font-weight: bold;">Student Name:</span>
          <span style="flex: 1; border-bottom: 1px solid #333; margin-left: 10px; height: 1.2rem;"></span>
        </div>
        <div style="margin-bottom: 25px; display: flex; align-items: flex-end;">
          <span style="font-size:1.1rem; font-weight: bold;">Father's Name:</span>
          <span style="flex: 1; border-bottom: 1px solid #333; margin-left: 10px; height: 1.2rem;"></span>
        </div>
        <div style="margin-bottom: 25px; display: flex; align-items: flex-end;">
          <span style="font-size:1.1rem; font-weight: bold;">Mother's Name:</span>
          <span style="flex: 1; border-bottom: 1px solid #333; margin-left: 10px; height: 1.2rem;"></span>
        </div>
        
        <div style="margin-bottom: 25px; display: flex; align-items: flex-end;">
          <span style="font-size:1.1rem; font-weight: bold;">Class:</span>
          <span style="flex: 1; border-bottom: 1px solid #333; margin-left: 10px; height: 1.2rem;"></span>
          <span style="font-size:1.1rem; font-weight: bold; margin-left: 15px;">Course:</span>
          <span style="flex: 2; border-bottom: 1px solid #333; margin-left: 10px; height: 1.2rem;"></span>
        </div>
        
        <div style="margin-bottom: 25px; display: flex; align-items: flex-end;">
          <span style="font-size:1.1rem; font-weight: bold;">Date of Birth:</span>
          <span style="flex: 1; border-bottom: 1px solid #333; margin-left: 10px; height: 1.2rem;"></span>
        </div>

        <div style="margin-bottom: 25px; display: flex; align-items: flex-end;">
          <span style="font-size:1.1rem; font-weight: bold;">School:</span>
          <span style="flex: 1; border-bottom: 1px solid #333; margin-left: 10px; height: 1.2rem;"></span>
        </div>
        <div style="margin-bottom: 25px; display: flex; align-items: flex-end;">
          <span style="font-size:1.1rem; font-weight: bold;">Contact Number:</span>
          <span style="flex: 1; border-bottom: 1px solid #333; margin-left: 10px; height: 1.2rem;"></span>
        </div>
        <div style="margin-bottom: 25px; display: flex; align-items: flex-end;">
          <span style="font-size:1.1rem; font-weight: bold;">Marks in Previous Class:</span>
          <span style="flex: 1; border-bottom: 1px solid #333; margin-left: 10px; height: 1.2rem;"></span>
        </div>
      </div>
      <div style="width: 140px;">
        <div style="width: 140px; height: 160px; border: 2px solid #555; text-align: center; padding-top: 10px; font-weight: bold; font-size: 0.9rem; color: #555; background: #fafafa;">
          Photograph
        </div>
      </div>
    </div>
    
    <div style="margin-bottom: 20px; display: flex; align-items: flex-end;">
      <span style="font-size:1.1rem; font-weight: bold;">Address:</span>
      <span style="flex: 1; border-bottom: 1px solid #333; margin-left: 10px; height: 1.2rem;"></span>
    </div>
    <div style="margin-bottom: 20px; border-bottom: 1px solid #333; height: 1.5rem; width: 100%;"></div>
    <div style="margin-bottom: 40px; border-bottom: 1px solid #333; height: 1.5rem; width: 100%;"></div>
    
    <div style="margin-bottom: 50px; display: flex; align-items: flex-end;">
      <span style="font-size:1.1rem; font-weight: bold;">Fees:</span>
      <span style="flex: 1; border-bottom: 1px solid #333; margin-left: 10px; height: 1.2rem;"></span>
    </div>
    
    <div style="margin-bottom: 20px; display: flex; align-items: flex-end; margin-top: 30px;">
      <span style="font-size:1.1rem; font-weight: bold;">Counsellor Remarks:</span>
      <span style="flex: 1; border-bottom: 1px solid #333; margin-left: 10px; height: 1.2rem;"></span>
    </div>
    <div style="margin-bottom: 60px; border-bottom: 1px solid #333; height: 1.5rem; width: 100%;"></div>
    
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 40px;">
      <div style="font-size: 1rem; font-weight: bold; width: 180px; border-top: 1px dashed #333; padding-top: 5px; text-align: center;">
        Counsellor Signature
      </div>
      <div style="font-size: 1rem; font-weight: bold; width: 180px; border-top: 1px dashed #333; padding-top: 5px; text-align: center;">
        Mentor Signature
      </div>
      <div style="font-size: 1rem; font-weight: bold; width: 180px; border-top: 1px dashed #333; padding-top: 5px; text-align: center;">
        Parent Signature
      </div>
    </div>
    
  </div>
  <div class="no-print" style="text-align: center; margin-top: 30px;">
    <button onclick="document.getElementById('blank-form-template').style.display='none'"
      style="background: #64748b; color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer;">Close Preview</button>
  </div>
</div>
</body>


</html>