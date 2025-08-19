<?php

namespace App\Helpers\Helpers;
use Carbon\Carbon;
use App\Models\Master\Master_admin;
use App\Models\WebSectionPermission;
use Illuminate\Support\Facades\Auth;
use App\Models\Master\Role_privilege;
use App\Models\Master\Visual_setting;

class Helper {
    public static function getCreatedByName($Master_admin){
        return Master_admin::where('status', 'active')->where('id', $Master_admin)->first()->user_name;
    }
    public static function getCreatedAtDateTime($date){
        return Carbon::createFromTimestamp(strtotime($date))->setTimezone('Asia/Kolkata')->format('d-m-Y h:i A');
    }
    public static function getCreatedAtDate($date){
        return Carbon::createFromTimestamp(strtotime($date))->setTimezone('Asia/Kolkata')->format('d-m-Y');
    }
    public static function getTimeFormat($time){
        return Carbon::createFromTimestamp(strtotime($time))->format('h:i A');
    }
    public static function getRoleName(){
        return Role_privilege::where('status', 'active')->where('id', Auth::guard('master_admins')->user()->role_id)->first()->role_name;
    }
    public static function getVisualImages(){
        return Visual_setting::where('status', 'active')->first();
    }

    public static function WebSectionPermissionsData()
    {
        $data = WebSectionPermission::where('status', 'active')
            ->select(['permissions'])
            ->first();

        if (!$data || !$data->permissions) {
            return [];
        }

        // Assuming permissions are stored as JSON or comma-separated string
        if (is_string($data->permissions)) {
            // If JSON
            $decoded = json_decode($data->permissions, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }

            // If comma-separated
            return array_map('trim', explode(',', $data->permissions));
        }

        // If already array
        return is_array($data->permissions) ? $data->permissions : [];
    }
}