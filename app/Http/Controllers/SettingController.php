<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all();
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $setting = Setting::find($request->id);

        if (!$setting) {
            return response()->json([
                'status' => 'error',
                'message' => 'Setting not found.',
            ], 404);
        }

        $rules = [
            'id' => 'required|exists:settings,id',
            'description' => 'nullable|string',
        ];

        if ($setting->type === 'file') {
            $rules['value'] = 'sometimes|file|image|max:2048';
        } else {
            $rules['value'] = 'sometimes|string';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        if ($request->remove_image == '1' && $setting->value && Storage::disk('public')->exists($setting->value)) {
            Storage::disk('public')->delete($setting->value);
            $setting->value = null;
        }

        if (!$setting) {
            return response()->json([
                'status' => 'error',
                'message' => 'Setting not found.',
            ], 404);
        }

        if ($request->hasFile('value')) {
            $setting->value = $request->file('value')->store('background', 'public');
        } else {
            $setting->value = $request->value;
        }

        $setting->description = $request->description;
        $setting->save();

        app(\App\Services\SettingService::class)->clearCache();

        return response()->json([
            'status' => 'success',
            'message' => 'Setting updated successfully.',
        ]);
    }
}
