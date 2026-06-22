<style>
  /* =========================
   EMAIL MAIN WRAPPER
========================= */

table[name="mjqemailid"] {
    background: #f4f7fb;
    padding: 30px 15px;
}

/* =========================
   MAIN CONTAINER
========================= */

table[name="mjqemailid"] > tbody > tr > td > table {
    max-width: 720px;
    margin: 40px auto !important;
    background: #ffffff;
    border-radius: 18px;
    overflow: hidden;
    border: 1px solid #e6ebf2 !important;
    box-shadow: 0 8px 30px rgba(16, 33, 90, 0.08);
}

/* =========================
   HEADER
========================= */

table[name="mjqemailid"] tr:first-child td[style*="#10215a"] {
    background: linear-gradient(135deg, #10215a, #1d347f) !important;
    padding: 12px 22px !important;
    border-bottom: none !important;
}

table[name="mjqemailid"] img {
    height: 60px !important;
    width: auto;
    transition: 0.3s ease;
}

/* =========================
   BODY SECTION
========================= */

table[name="mjqemailid"] td[style*="color:#444"] {
    padding: 45px 45px 35px 45px !important;
    font-size: 15px !important;
    line-height: 30px !important;
    color: #4b5563 !important;
    text-align: left !important;
}

/* =========================
   HEADINGS INSIDE MAIL
========================= */

table[name="mjqemailid"] h1,
table[name="mjqemailid"] h2,
table[name="mjqemailid"] h3 {
    color: #10215a;
    margin-top: 0;
    margin-bottom: 18px;
    font-weight: 700;
}

/* =========================
   PARAGRAPH STYLING
========================= */

table[name="mjqemailid"] p {
    margin: 0 0 16px 0;
    color: #4b5563;
    line-height: 28px;
}

/* =========================
   TEMP PASSWORD / OTP BOX
========================= */

table[name="mjqemailid"] strong {
    background: #f3f6ff;
    color: #10215a;
    padding: 10px 18px;
    border-radius: 10px;
    letter-spacing: 3px;
    font-size: 20px;
    display: inline-block;
    margin: 10px 0;
    border: 1px dashed #10215a;
}

/* =========================
   BUTTON DESIGN
========================= */

table[name="mjqemailid"] a {
    transition: 0.3s ease;
}

table[name="mjqemailid"] .mail-btn,
table[name="mjqemailid"] a.mail-btn {
    display: inline-block;
    background: linear-gradient(135deg, #10215a, #2142a3);
    color: #ffffff !important;
    padding: 14px 28px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    margin-top: 15px;
}

table[name="mjqemailid"] .mail-btn:hover {
    opacity: 0.9;
}

/* =========================
   KIND REGARDS SECTION
========================= */

table[name="mjqemailid"] p:last-child {
    margin-top: 30px !important;
    padding-top: 20px !important;
    border-top: 1px solid #e5e7eb;
    color: #374151;
}

/* =========================
   FOOTER
========================= */

table[name="mjqemailid"] td[style*="background-color:#10215a"] {
    background: linear-gradient(135deg, #10215a, #162d73) !important;
    padding: 24px 20px !important;
}

table[name="mjqemailid"] td[style*="background-color:#10215a"] div {
    font-size: 13px !important;
    color: rgba(255, 255, 255, 0.9) !important;
    line-height: 24px;
}

/* =========================
   RESPONSIVE
========================= */

@media only screen and (max-width: 768px) {

    table[name="mjqemailid"] > tbody > tr > td > table {
        width: 100% !important;
        margin: 20px auto !important;
    }

    table[name="mjqemailid"] td[style*="color:#444"] {
        padding: 30px 22px !important;
        font-size: 14px !important;
        line-height: 26px !important;
    }

    table[name="mjqemailid"] img {
        height: 52px !important;
    }

    table[name="mjqemailid"] strong {
        font-size: 18px;
        letter-spacing: 2px;
    }
}
</style>    {{-- <h1>{{ $mailData['subject'] }}</h1> --}}
<table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" name="mjqemailid" content="B0WB7P9VV27ACYA96DTTHDGYXR1I0SUB">

  <tbody>

    <tr>

      <td align="center" valign="top">

        <table border="0" cellpadding="10" cellspacing="0" width="100%" style="border:1px solid #ddd;margin:50px 0px 100px 0px;text-align:center;color:#363636;font-family:\'Montserrat\',Arial,Helvetica,sans-serif;background-color:white">

          <tbody>

            <tr>

              <td align="center" valign="top" style="padding:0px; background: #10215a; border-bottom: 2px solid #10215a;">

                <table border="0" cellpadding="0" cellspacing="10" width="100%">

                  <tbody>

                    <tr>

                      <td align="center" style="text-align: center;" valign="middle"><a style="font-family:\'Ubuntu\',sans-serif;color:#ff3000;font-weight:300;display:block;letter-spacing:-1.5px;text-decoration:none;margin-top:2px" href="#"><img src="{{ asset(env('LOGO_PATH')) }}" style="padding-top:0;display:inline-block;vertical-align:middle;margin-right:0px;height:55px" class="CToWUd"></a></td>

                    </tr>

                  </tbody>

                </table>

              </td>

            </tr>

            <tr>

              <td align="center" valign="top">

                <table border="0" cellpadding="0" cellspacing="10" width="100%">

                  <tbody>

                    <tr>

                      <td align="left" valign="top" style="color:#444;font-size:14px">

                        <?= $mailData['body'] ;?>

                        <p style="margin:0;padding:10px 0px">Kind regards,<br>The {{ env('APP_NAME') }} Team</p>

                      </td>

                    </tr>

                  </tbody>

                </table>

              </td>

            </tr>

            <tr>

              <td align="center" valign="top" style="background-color:#10215a;color:white">

                <table border="0" cellpadding="0" cellspacing="10" width="100%">

                  <tbody>

                    <tr>

                      <td align="center" valign="top" width="80%">

                        <div style="margin:0;padding:0;color:#fff;font-size:13px">Copyright © <?=date("Y");?> <a href="#" style="color:white;text-decoration:none"> {{ env('APP_NAME') }} </a>. All rights reserved.</div>

                      </td>

                    </tr>

                  </tbody>

                </table>

              </td>

            </tr>

          </tbody>

        </table>

      </td>

    </tr>

  </tbody>

</table>

