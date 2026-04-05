<div id="tab-documents" class="tab-section">
    <div class="gold-bar"></div>
    <div class="section-title">📄 Official Letterhead</div>
    <div class="section-sub">Generate and print official Meritroot documents.</div>

    <div class="card mb-8" style="background:var(--bg-cream); border:1px solid #e2e8f0;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <div style="font-weight:800; color:var(--navy); font-size:1.1rem;">Letterhead Preview</div>
            <button onclick="printDocument()"
                style="background:var(--primary); color:white; border:none; padding:10px 24px; border-radius:10px; font-weight:700; cursor:pointer;">🖨️
                Print Document</button>
        </div>

        <!-- Printable Letterhead Area -->
        <div class="print-document-area"
            style="background:white; border:1px solid #cbd5e1; padding:40px; box-shadow:0 10px 25px rgba(0,0,0,0.05); border-radius:8px; max-width:850px; margin:0 auto;">

            <!-- Letterhead Header -->
            <div
                style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #C8960C; padding-bottom: 20px; margin-bottom: 20px;">
                <div style="flex-shrink: 0;">
                    <img src="logo.svg" alt="Meritroot logo" style="height: 48px; width: auto;">
                </div>
                <div style="text-align: right; padding-left: 15px;">
                    <div
                        style="font-family: 'Inter', sans-serif; font-size: 1.1rem; font-weight: 800; color: #0A1628; margin-bottom: 4px; letter-spacing: 0.02em; text-transform: uppercase; white-space: nowrap;">
                        MERITROOT PRIVATE LIMITED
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
                style="font-size: 0.8rem; color: #64748b; margin-bottom: 30px; line-height: 1.6; border-bottom: 1px solid #f1f5f9; padding-bottom: 15px; text-align:center;">
                <strong>Campus Address:</strong> 1st Floor, Shree Krishna Arcade, Chakrata Road, Sudhowala, Dehradun,
                Uttarakhand - 248015<br>
                <strong>Contact:</strong> +91 74174 54936 | <strong>Email:</strong> info@meritroot.in |
                <strong>Web:</strong> www.meritroot.in
            </div>

            <!-- Content Area Editable for Document -->
            <div style="min-height:400px; padding:20px 0;">
                <h2
                    style="font-family:'Inter', sans-serif; font-weight:800; font-size:1.2rem; margin-bottom:20px; text-align:center; padding-top:20px; color:#cbd5e1;">
                    [ Document Content Goes Here ]</h2>
            </div>

            <!-- Footer Signatory Area -->
            <div
                style="margin-top:40px; border-top: 1px solid #f1f5f9; padding-top:20px; display:flex; justify-content:flex-end;">
                <div style="text-align: center; margin-top:30px;">
                    <div
                        style="width: 220px; border-top: 2px solid #C8960C; padding-top: 8px; font-weight: 800; font-size: 0.85rem; color: #0A1628;">
                        Authorized Signatory</div>
                    <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 2px; text-transform: uppercase;">
                        Meritroot Private Limited</div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    @media print {

        /* Hide practically everything except the document area when printing */
        body.printing-doc #tab-documents {
            display: block !important;
        }

        body.printing-doc #tab-documents>*:not(.card) {
            display: none !important;
        }

        body.printing-doc #tab-documents .card {
            border: none !important;
            background: white !important;
            box-shadow: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        body.printing-doc #tab-documents .card>*:not(.print-document-area) {
            display: none !important;
        }

        body.printing-doc .print-document-area {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            max-width: 100% !important;
            margin: 0 !important;
        }

        body.printing-doc .sidebar,
        body.printing-doc .topbar,
        body.printing-doc .content-scroll>*:not(#tab-documents) {
            display: none !important;
        }

        body.printing-doc .content-scroll {
            padding: 0 !important;
            height: auto !important;
            overflow: visible !important;
        }
    }
</style>
<script>
    function printDocument() {
        document.body.classList.add('printing-doc');
        window.print();
        setTimeout(() => {
            document.body.classList.remove('printing-doc');
        }, 500);
    }
</script>