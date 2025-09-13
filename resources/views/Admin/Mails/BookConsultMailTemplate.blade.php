<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>New Enquiry Notification</title>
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
      <!-- Header Section -->
      <div
        style="
          background: linear-gradient(341deg, #000000 0%, #1a1a1a 100%);
          color: #ffffff;
          text-align: center;
          padding: 40px 20px;
        "
      >
        <div style="max-width: 180px; margin: 0 auto">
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
          New Enquiry Received via Website
        </h1>
      </div>

      <!-- Main Content -->
      <div style="padding: 30px 40px; color: #333333">
        <p style="font-size: 16px; margin-bottom: 10px">
          Dear <strong>Admin</strong>,
        </p>
        <p style="font-size: 15px; color: #555555; line-height: 1.6">
          You have received a new enquiry through the website form. Below are
          the details submitted by the customer:
        </p>

        <!-- Details Table -->
        <table
          style="
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            font-size: 14px;
            color: #444;
          "
        >
          <tr>
            <td style="padding: 8px 0; font-weight: bold;">Customer Name:</td>
            <td>{{ !empty($details['name'])?$details['name']:'-' }}</td>
          </tr>
          <tr>
            <td style="padding: 8px 0; font-weight: bold;">Email Address:</td>
            <td>{{ !empty($details['email'])?$details['email']:'-' }}</td>
          </tr>
          <tr>
            <td style="padding: 8px 0; font-weight: bold;">Phone Number:</td>
            <td>{{ !empty($details['phone'])?$details['phone']:'-' }}</td>
          </tr>
          <tr>
            <td style="padding: 8px 0; font-weight: bold;">Society Name:</td>
            <td>{{ !empty($details['society_name'])?$details['society_name']:'-' }}</td>
          </tr>
          <tr>
            <td style="padding: 8px 0; font-weight: bold;">Address:</td>
            <td>
              {{ !empty($details['address'])?$details['address']:'-' }}
              {{ !empty($details['area'])?'':'' }}
            </td>
          </tr>
        @if(!empty($details['area']))
          <tr>
            <td style="padding: 8px 0; font-weight: bold;">Area:</td>
            <td>
              {{ !empty($details['area'])?''.$details['area']:'-' }}
            </td>
          </tr>
        @endif         
          <tr>
            <td style="padding: 8px 0; font-weight: bold;">Subject of Enquiry:</td>
            <td>Enquiry regarding 
              {{ !empty($details['service_type'])?$details['service_type']:'-' }}
              
            </td>
          </tr>
          @if(!empty($details['flat_size']))
          <tr>
            <td style="padding: 8px 0; font-weight: bold;">Flat size:</td>
            <td>
              {{ !empty($details['flat_size'])?$details['flat_size']:'' }}
              {{ !empty($details['flat_size_other'])?' - '.$details['flat_size_other']:'-' }}
            </td>
          </tr>
          @endif
          <tr>
            <td style="padding: 8px 0; font-weight: bold;">Date &amp; Time Submitted:</td>
            @php date_default_timezone_set('Asia/Kolkata');  @endphp
            <td>{{ !empty($details['date_time'])?$details['date_time']:date('d M Y h:i A') }}</td>
          </tr>
        </table>

        <p style="margin-top: 30px; font-size: 15px; color: #555555">
          Please review the enquiry and respond to the customer at your earliest
          convenience.
        </p>

        <p style="font-size: 15px; margin-top: 30px">
          Regards,<br />
          <strong>COMMUNIQUE INDIA</strong>
        </p>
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
        <a href="https://www.furnishmynest.com" style="color: #999999; text-decoration: none;">www.furnishmynest.com</a>
      </div>
    </div>
  </body>
</html>
