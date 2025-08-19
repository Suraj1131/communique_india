<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Welcome Email</title>
  </head>
  <body
    style="
      margin: 0;
      padding: 0;
      background-color: #f5f7fa;
      font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    "
  >
    <div
      style="
        max-width: 650px;
        margin: 40px auto;
        background-color: #ffffff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      "
    >
      <!-- Hero Section -->
      <!-- <div style="background: linear-gradient(90deg, #01AA23, #0193FF); color: #ffffff; text-align: center; padding: 40px 20px;"> -->
      <div
        style="
          background: linear-gradient(341deg, #000000 0%, #1a1a1a 100%) !important;
          color: #ffffff;
          text-align: center;
          padding: 40px 20px;
        "
      ><div style="max-width: 180px; margin: 0 auto;">
        @php

        use App\Models\Master\Visual_setting;
        use App\Models\Master\General_setting;

        $setting = General_setting::where('status', 'active')->orderBy('id', 'desc')->first();
        $visual_setting = Visual_setting::where('status', 'active')->orderBy('id', 'desc')->first();

        @endphp

        @php
          $slider_img = !empty($visual_setting->logo_email_image_path)
            ? url('/') . Storage::url($visual_setting->logo_email_image_path)
            : URL::asset('front/images/logo.svg');
        @endphp
        <img src="{{$slider_img}}" alt="Company Logo" style="max-width: 120%;">
      </div>
        <h1 style="margin-top: 20px; font-size: 24px; line-height: 1.4">
         Acknowledgment of Your Request
        </h1>
      </div>

      <!-- Content Section -->
      <div style="padding: 30px 40px; text-align: center">
        <h2 style="font-size: 24px; margin-bottom: 20px; color: #333333">
          Hi {{!empty($details['name'])?$details['name']:'User'}},
        </h2>
        <p
          style="
            font-size: 15px;
            color: #666666;
            line-height: 1.6;
            margin-bottom: 30px;
          "
        >
          Thank you for reaching out. We would like to confirm that we have successfully received your request.
Our team is currently reviewing the details and will get back to you shortly with any updates or the next steps. In the meantime, if you have any additional information to share, please feel free to reply to this email.
        </p>


        <div
          style="
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eeeeee;
            font-size: 14px;
            color: #999999;
            text-align: center;
          "
        >
          Need help? Contact our support team at
          <a
            href="mailto:support@furnishmynest.com"
            style="color: #d2042d; text-decoration: none"
            >support@furnishmynest.com</a
          >
        </div>
      </div>

      <!-- Footer -->
      <div
        style="
          text-align: center;
          font-size: 12px;
          color: #cccccc;
          margin: 0px 0 10px;
        "
      >
        &copy; 2025 furnishmynest.com. All rights reserved.<br />
        www.furnishmynest.com
      </div>
    </div>
  </body>
</html>
