<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\SettingRepository;
use App\Http\Requests\GeneralSettingsRequest;
use App\Http\Requests\SeoSettingsRequest;
use App\Http\Requests\AnalyticsSettingsRequest;
use App\Http\Requests\SocialSettingsRequest;

class SettingsController extends Controller
{
    protected $settingRepository;

    public function __construct(SettingRepository $settingRepository)
    {
        $this->settingRepository = $settingRepository;
    }

    public function index()
    {
        return view('admin.settings.index');
    }

    public function updateGeneral(GeneralSettingsRequest $request)
    {
        // Handle logo upload
        if ($request->hasFile('site_logo')) {
            $this->settingRepository->uploadImage($request->file('site_logo'), 'site_logo', 'uploads/logos');
        }

        // Handle favicon upload
        if ($request->hasFile('site_favicon')) {
            $this->settingRepository->uploadImage($request->file('site_favicon'), 'site_favicon', 'uploads/favicons');
        }

        // Update general settings
        $settings = ['site_name', 'site_email', 'site_phone', 'site_phone_2', 'site_address', 'currency_symbol', 'currency_code'];
        $data = [];
        foreach ($settings as $setting) {
            if ($request->has($setting)) {
                $data[$setting] = $request->$setting;
            }
        }

        $this->settingRepository->updateSettings($data);

        return redirect()->route('admin.settings')->with('success', 'General settings updated successfully!');
    }

    public function updateSeo(SeoSettingsRequest $request)
    {
        $settings = ['meta_title', 'meta_description', 'meta_keywords'];
        $data = [];
        foreach ($settings as $setting) {
            if ($request->has($setting)) {
                $data[$setting] = $request->$setting;
            }
        }

        $this->settingRepository->updateSettings($data);

        return redirect()->route('admin.settings')->with('success', 'SEO settings updated successfully!');
    }

    public function updateAnalytics(AnalyticsSettingsRequest $request)
    {
        $settings = ['google_analytics'];
        $data = [];
        foreach ($settings as $setting) {
            if ($request->has($setting)) {
                $data[$setting] = $request->$setting;
            }
        }

        $this->settingRepository->updateSettings($data);

        return redirect()->route('admin.settings')->with('success', 'Analytics settings updated successfully!');
    }

    public function updateSocial(SocialSettingsRequest $request)
    {
        $settings = ['facebook_url', 'instagram_url', 'tripadvisor_url', 'booking_url', 'tiktok_url'];
        $data = [];
        foreach ($settings as $setting) {
            if ($request->has($setting)) {
                $data[$setting] = $request->$setting;
            }
        }

        $this->settingRepository->updateSettings($data);

        return redirect()->route('admin.settings')->with('success', 'Social media settings updated successfully!');
    }

    public function updateAbout(\Illuminate\Http\Request $request)
    {
        try {
            $settings = [
                'about_title', 'about_subtitle', 'about_description', 'about_description_2',
                'about_faq_1_question', 'about_faq_1_answer', 'about_faq_2_question', 'about_faq_2_answer'
            ];
            
            $data = [];
            foreach ($settings as $setting) {
                if ($request->has($setting)) {
                    $data[$setting] = $request->$setting;
                }
            }

            // Handle image uploads
            if ($request->hasFile('about_building_image')) {
                $this->settingRepository->uploadImage($request->file('about_building_image'), 'about_building_image', 'uploads/about');
            }

            if ($request->hasFile('about_interior_image')) {
                $this->settingRepository->uploadImage($request->file('about_interior_image'), 'about_interior_image', 'uploads/about');
            }

            // Handle facilities
            if ($request->has('facilities')) {
                $data['facilities'] = json_encode($request->facilities);
            }

            $this->settingRepository->updateSettings($data);

            return redirect()->route('admin.about-settings')->with('success', 'About page settings updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.about-settings')->with('error', 'Failed to update about settings: ' . $e->getMessage());
        }
    }

    public function aboutSettings()
    {
        return view('admin.settings.about');
    }
}