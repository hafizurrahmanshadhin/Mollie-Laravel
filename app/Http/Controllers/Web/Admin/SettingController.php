<?php

namespace App\Http\Controllers\Web\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\SettingRequest;
use App\Models\DynamicPage;
use App\Models\Setting;
use App\Rules\HasSpaceToAddComma;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SettingController extends Controller {

    public function index() {
        $setting = Setting::latest('id')->first();
        return view('backend.layout.setting.setting', compact('setting'));
    }

    public function additional() {
        return view('backend.layout.setting.dynamic-page');
    }

    public function update(SettingRequest $request) {
        $setting = Setting::latest('id')->first();

        // Check Exit Of Setting
        if ($setting == null) {
            $setting = new Setting();
        }

        $setting->title       = $request->title;
        $setting->address     = $request->address;
        $setting->description = $request->description;
        $setting->email       = $request->email;
        $setting->phone       = $request->phone;
        $setting->office_time = $request->office_time;
        $setting->footer_text = $request->footer_text;

        // Upload Logo
        if (!empty($request['logo'])) {
            if (!empty($setting->logo)) {
                // Remove Old File
                @unlink(public_path('/') . $setting->logo);
            }
            $logo          = Helper::fileUpload($request->logo, 'setting', 'logo');
            $setting->logo = $logo;
        }

        // Upload Favicon
        if (!empty($request['favicon'])) {
            if (!empty($setting->favicon)) {
                // Remove Old File
                @unlink(public_path('/') . $setting->favicon);
            }
            $favicon          = Helper::fileUpload($request->favicon, 'setting', 'favicon');
            $setting->favicon = $favicon;
        }
        $setting->save();
        return redirect()->route('admin.setting')->with('t-success', 'Update successfully.');
    }

    /**
     *
     * Dynamic Pages
     *
     */

    public function dynamicPageCreate() {
        return view('backend.layout.setting.dynamic-page');
    }

    public function dynamicPageStore(Request $request) {
        $messages = [
            'page_title.required'   => 'The page title is required.',
            'page_title.string'     => 'The page title must be a string.',
            'page_title.max'        => 'The page title must not exceed 100 characters.',
            'page_content.required' => 'The page content is required.',
            'page_content.string'   => 'The page content must be a string.',
        ];

        $request->validate([
            'page_title'   => 'required|string|max:100',
            'page_content' => 'required|string',
        ], $messages);

        $data               = new DynamicPage();
        $data->page_title   = $request->page_title;
        $data->page_slug    = Str::slug($request->page_title);
        $data->page_content = $request->page_content;
        $data->save();

        return redirect()->route('admin.dynamic_page.create')->with('t-success', 'New pages added successfully.');
    }

    public function dynamicPageEdit($id) {
        return view('backend.layout.setting.dynamic-page');
    }

    public function dynamicPageUpdate(Request $request, $id) {

        $messages = [
            'page_title.required'   => 'The page title is required.',
            'page_title.string'     => 'The page title must be a string.',
            'page_title.max'        => 'The page title must not exceed 100 characters.',
            'page_content.required' => 'The page content is required.',
            'page_content.string'   => 'The page content must be a string.',
        ];

        $request->validate([
            'page_title'   => 'required|string|max:100',
            'page_content' => 'required|string',
        ], $messages);

        $data               = DynamicPage::findOrFail($id);
        $data->page_title   = $request->page_title;
        $data->page_slug    = Str::slug($request->page_title);
        $data->page_content = $request->page_content;
        $data->update();

        return redirect()->route('admin.dynamic_page.create')->with('t-success', 'Selected pages updated successfully.');
    }

    public function dynamicPageDelete($id) {
        DynamicPage::findOrFail($id)->delete();
        return redirect()->route('admin.dynamic_page.create')->with('t-success', 'Selected pages deleted successfully.');

    }

    public function showDynamicPage($page_title) {
        // Find the dynamic page by slug (slug is generated from the page title)
        $page = DynamicPage::where('page_slug', $page_title)->firstOrFail();

        // Pass the dynamic page content to the view
        return view('backend.layout.setting.dynamic-page-show', compact('page'));
    }

    public function mailSetting() {
        return view('backend.layout.setting.mail-setting');
    }
    /**
     * Update Mail Setting
     *
     */
    public function mailSettingUpdate(Request $request) {
        $messages = [
            'mail_mailer.required'       => 'The mailer is required.',
            'mail_mailer.string'         => 'The mailer must be a string.',
            'mail_host.required'         => 'The mail host is required.',
            'mail_host.string'           => 'The mail host must be a string.',
            'mail_port.required'         => 'The mail port is required.',
            'mail_port.string'           => 'The mail port must be a string.',
            'mail_username.nullable'     => 'The mail username must be a string.',
            'mail_password.nullable'     => 'The mail password must be a string.',
            'mail_encryption.nullable'   => 'The mail encryption must be a string.',
            'mail_from_address.required' => 'The mail from address is required.',
            'mail_from_address.string'   => 'The mail from address must be a string.',
        ];

        $request->validate([
            'mail_mailer'       => ['required', 'string', new HasSpaceToAddComma()],
            'mail_host'         => ['required', 'string', new HasSpaceToAddComma()],
            'mail_port'         => ['required', 'string', new HasSpaceToAddComma()],
            'mail_username'     => ['required', 'string', new HasSpaceToAddComma()],
            'mail_password'     => ['required', 'string', new HasSpaceToAddComma()],
            'mail_encryption'   => ['required', 'string', new HasSpaceToAddComma()],
            'mail_from_address' => ['required', 'string'],
        ], $messages);

        try {
            $envContent = File::get(base_path('.env'));
            $lineBreak  = "\n";
            $envContent = preg_replace([
                '/MAIL_MAILER=(.*)\s/',
                '/MAIL_HOST=(.*)\s/',
                '/MAIL_PORT=(.*)\s/',
                '/MAIL_USERNAME=(.*)\s/',
                '/MAIL_PASSWORD=(.*)\s/',
                '/MAIL_ENCRYPTION=(.*)\s/',
                '/MAIL_FROM_ADDRESS=(.*)\s/',
            ], [
                'MAIL_MAILER=' . $request->mail_mailer . $lineBreak,
                'MAIL_HOST=' . $request->mail_host . $lineBreak,
                'MAIL_PORT=' . $request->mail_port . $lineBreak,
                'MAIL_USERNAME=' . $request->mail_username . $lineBreak,
                'MAIL_PASSWORD=' . $request->mail_password . $lineBreak,
                'MAIL_ENCRYPTION=' . $request->mail_encryption . $lineBreak,
                'MAIL_FROM_ADDRESS=' . '"' . $request->mail_from_address . '"' . $lineBreak,
            ], $envContent);

            if ($envContent !== null) {
                File::put(base_path('.env'), $envContent);
            }
            return redirect()->back()->with('t-success', 'Mail Setting Update successfully.');
        } catch (\Throwable $th) {
            return redirect(route('book.index'))->with('t-error', 'Mail Setting Update Failed');
        }
    }
}
