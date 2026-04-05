<div id="tab-register" class="tab-section">
      <div class="gold-bar" style="background:var(--primary);"></div>
      <div class="section-title">📋 Official Student Registration</div>
      <div class="section-sub">Digital enrollment portal for academic year 2024-25.</div>

      <!-- Action Buttons -->
      <div style="display:flex; flex-wrap:wrap; gap:12px; margin-bottom:25px;">
        <button onclick="submitForm()"
          style="background:var(--primary); color:white; border:none; padding:12px 24px; border-radius:10px; font-weight:800; font-size:0.85rem; cursor:pointer; display:flex; align-items:center; gap:10px; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2);">
          ✅ SUBMIT ENROLLMENT
        </button>
        <button onclick="printForm()"
          style="background:var(--navy); color:white; border:none; padding:12px 24px; border-radius:10px; font-weight:800; font-size:0.85rem; cursor:pointer; display:flex; align-items:center; gap:10px;">
          🖨️ PRINT FILLED FORM
        </button>
        <button onclick="printBlankForm()"
          style="background:#f8fafc; color:var(--navy); border:1px dashed var(--navy); padding:12px 24px; border-radius:10px; font-weight:800; font-size:0.85rem; cursor:pointer; display:flex; align-items:center; gap:10px;">
          🖨️ PRINT BLANK FORM
        </button>
        <button onclick="downloadJSON()"
          style="background:white; color:var(--navy); border:1px solid #e2e8f0; padding:12px 24px; border-radius:10px; font-weight:800; font-size:0.85rem; cursor:pointer; display:flex; align-items:center; gap:10px; box-shadow: var(--shadow-sm);">
          ⬇️ EXPORT JSON
        </button>
        <button onclick="clearForm()"
          style="background:white; color:#dc2626; border:1px solid #fee2e2; padding:12px 24px; border-radius:10px; font-weight:800; font-size:0.85rem; cursor:pointer; display:flex; align-items:center; gap:10px;">
          🔄 RESET
        </button>
      </div>

      <!-- Success/Error Message -->
      <div id="form-success"
        style="display:none; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:12px; padding:18px; margin-bottom:20px; color:#15803d; font-weight:700; font-size:0.9rem; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        🎉 Registration Initialized! Data has been archived.
      </div>
      <div id="form-error"
        style="display:none; background:#fee2e2; border:1px solid #fecaca; border-radius:12px; padding:18px; margin-bottom:20px; color:#dc2626; font-weight:700; font-size:0.9rem;">
        ⚠️ Error: Please complete all mandatory fields (*)
      </div>

      <div id="registration-form-area">
        <!-- SECTION A: Student Info -->
        <div class="card mb-6" style="border-left: 6px solid var(--navy);">
          <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
            <div
              style="background:var(--navy); color:var(--gold-light); width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:0.9rem; flex-shrink:0;">
              A</div>
            <div
              style="font-weight:900; font-size:1.1rem; color:var(--navy); text-transform:uppercase; letter-spacing:1px;">
              Candidate Profile</div>
          </div>
          <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px,1fr)); gap:18px;">
            <div>
              <label class="frm-label">Candidate Name <span style="color:var(--primary);">*</span></label>
              <input id="f-name" type="text" placeholder="As per Adhaar/School records" class="frm-input" />
            </div>
            <div>
              <label class="frm-label">Date of Birth <span style="color:var(--primary);">*</span></label>
              <input id="f-dob" type="date" class="frm-input" />
            </div>
            <div>
              <label class="frm-label">Gender <span style="color:var(--primary);">*</span></label>
              <select id="f-gender" class="frm-input">
                <option value="">-- Choose --</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
              </select>
            </div>
            <div>
              <label class="frm-label">Academic Grade <span style="color:var(--primary);">*</span></label>
              <select id="f-class" class="frm-input">
                <option value="">-- Select Class --</option>
                <option>Class 9</option>
                <option>Class 10</option>
                <option>Class 11</option>
                <option>Class 12</option>
                <option>12th Passed (Dropper)</option>
              </select>
            </div>
            <div>
              <label class="frm-label">School / College Name</label>
              <input id="f-school" type="text" placeholder="Current institution" class="frm-input" />
            </div>
            <div>
              <label class="frm-label">Educational Board <span style="color:var(--primary);">*</span></label>
              <select id="f-board" class="frm-input">
                <option value="">-- Choose --</option>
                <option>CBSE</option>
                <option>ICSE</option>
                <option>Uttarakhand Board</option>
                <option>Other State Board</option>
              </select>
            </div>
            <div>
              <label class="frm-label">Last Cumulative Score (%)</label>
              <input id="f-score" type="text" placeholder="e.g. 92.5" class="frm-input" />
            </div>
            <div>
              <label class="frm-label">Aadhar Identification</label>
              <input id="f-aadhar" type="text" placeholder="12-digit UID" maxlength="12" class="frm-input" />
            </div>
          </div>
        </div>

        <!-- SECTION B: Program Selection -->
        <div class="card mb-6" style="border-left: 6px solid var(--gold);">
          <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
            <div
              style="background:var(--gold); color:var(--navy); width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:0.9rem; flex-shrink:0;">
              B</div>
            <div
              style="font-weight:900; font-size:1.1rem; color:var(--navy); text-transform:uppercase; letter-spacing:1px;">
              Program Architecture</div>
          </div>
          <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px,1fr)); gap:18px;">
            <div>
              <label class="frm-label">Primary Target Exam <span style="color:var(--primary);">*</span></label>
              <select id="f-exam" class="frm-input">
                <option value="">-- Choose --</option>
                <option>JEE Main & Advanced</option>
                <option>NEET-UG</option>
                <option>JEE + Foundation</option>
                <option>NEET + Foundation</option>
              </select>
            </div>
            <div>
              <label class="frm-label">Learning Track <span style="color:var(--primary);">*</span></label>
              <select id="f-program" class="frm-input">
                <option value="">-- Choose --</option>
                <option>Two-Year Foundation CLP (Class 9–10)</option>
                <option>Four-Year Integrated CLP (Class 9–12)</option>
                <option>Two-Year CLP (Class 11–12)</option>
                <option>One-Year Dropper CLP</option>
              </select>
            </div>
            <div>
              <label class="frm-label">Preferred Batch Schedule</label>
              <select id="f-batch" class="frm-input">
                <option value="">-- Choose --</option>
                <option>Regular: 4:00 PM – 7:30 PM</option>
                <option>Dropper Full Day: 8:00 AM – 6:00 PM</option>
              </select>
            </div>
            <div>
              <label class="frm-label">Residential Housing</label>
              <select id="f-hostel" class="frm-input">
                <option value="">-- No Hostel --</option>
                <option>Premium Wing (₹1.20L/yr)</option>
                <option>Standard Wing (₹90k/yr)</option>
              </select>
            </div>
            <div>
              <label class="frm-label">Academy Transport</label>
              <select id="f-transport" class="frm-input">
                <option value="">-- No --</option>
                <option>Yes – Reserve Bus Seat</option>
              </select>
            </div>
            <div>
              <label class="frm-label">Referral Source</label>
              <select id="f-source" class="frm-input">
                <option value="">-- Choose --</option>
                <option>Friend / Referral</option>
                <option>Google / Web</option>
                <option>Social Media</option>
                <option>Outdoor Media</option>
                <option>Campus Walk-in</option>
              </select>
            </div>
          </div>
        </div>

        <!-- SECTION C: Contact Info -->
        <div class="card mb-6" style="border-left: 6px solid var(--primary);">
          <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
            <div
              style="background:var(--primary); color:white; width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:0.9rem; flex-shrink:0;">
              C</div>
            <div
              style="font-weight:900; font-size:1.1rem; color:var(--navy); text-transform:uppercase; letter-spacing:1px;">
              Communication Links</div>
          </div>
          <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px,1fr)); gap:18px;">
            <div>
              <label class="frm-label">Student Mobile <span style="color:var(--primary);">*</span></label>
              <input id="f-smobile" type="tel" placeholder="10-digit primary" class="frm-input" maxlength="10" />
            </div>
            <div>
              <label class="frm-label">Primary Email</label>
              <input id="f-email" type="email" placeholder="example@gmail.com" class="frm-input" />
            </div>
            <div>
              <label class="frm-label">Father's Name <span style="color:var(--primary);">*</span></label>
              <input id="f-father" type="text" placeholder="As per records" class="frm-input" />
            </div>
            <div>
              <label class="frm-label">Father's Contact <span style="color:var(--primary);">*</span></label>
              <input id="f-fmobile" type="tel" placeholder="10-digit number" class="frm-input" maxlength="10" />
            </div>
            <div style="grid-column: span 2;">
              <label class="frm-label">Residential Address <span style="color:var(--primary);">*</span></label>
              <textarea id="f-address" rows="2" placeholder="Full address with Landmark and Pin Code" class="frm-input"
                style="resize:vertical;"></textarea>
            </div>
          </div>
        </div>

        <!-- SECTION D: Declaration -->
        <div class="card mb-6" style="border-left: 6px solid #10b981;">
          <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
            <div
              style="background:#10b981; color:white; width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:0.9rem; flex-shrink:0;">
              D</div>
            <div
              style="font-weight:900; font-size:1.1rem; color:var(--navy); text-transform:uppercase; letter-spacing:1px;">
              Guardian Declaration</div>
          </div>
          <div style="display:grid; gap:12px;">
            <label
              style="display:flex; align-items:flex-start; gap:12px; cursor:pointer; font-size:0.875rem; color:#475569; line-height:1.6;">
              <input id="f-decl1" type="checkbox" style="margin-top:4px; flex-shrink:0; accent-color:var(--navy);" />
              I hereby confirm that all provided details are authentic. <span style="color:var(--primary);">*</span>
            </label>
            <label
              style="display:flex; align-items:flex-start; gap:12px; cursor:pointer; font-size:0.875rem; color:#475569; line-height:1.6;">
              <input id="f-decl2" type="checkbox" style="margin-top:4px; flex-shrink:0; accent-color:var(--navy);" />
              I agree to comply with the Academy's code of conduct. <span style="color:var(--primary);">*</span>
            </label>
          </div>
          <div style="margin-top:20px; display:grid; grid-template-columns:1fr 1fr; gap:18px;">
            <div>
              <label class="frm-label">Assigned Admin</label>
              <input id="f-admin-name" type="text" placeholder="Internal name" class="frm-input" />
            </div>
            <div>
              <label class="frm-label">Registration Date</label>
              <input id="f-regdate" type="date" class="frm-input" />
            </div>
          </div>
        </div>
      </div>

      <!-- Physical Submission Info -->
      <div
        style="background:var(--bg-cream); border:1px solid var(--gold); border-radius:12px; padding:20px; margin-top:10px; font-size:0.85rem; color:var(--navy); line-height:1.8; box-shadow: var(--shadow-sm);">
        <strong style="color:var(--primary); text-transform:uppercase; letter-spacing:1px;">📬 Off-line Verification
          Protocol:</strong><br>
        1. <strong>Academic Centre:</strong> Visit 1st Floor, Shree Krishna Arcade, Chakrata Rd, Sudhowala.<br>
        2. <strong>Documentation:</strong> Please carry 2 passport photos, Aadhar copy, and Marksheets.<br>
        3. <strong>Admin Helpline:</strong> Call +91 74174 54936 for enrollment status.
      </div>
    </div>


    <!-- PAYMENT OPTIONS -->
