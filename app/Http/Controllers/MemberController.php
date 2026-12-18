<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\HomepageMemberSection;
use App\Models\RegistrationPageContent;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = Member::orderBy('homepage_order')->orderByDesc('id')->get();
        $memberSection = HomepageMemberSection::query()->first()
            ?? new HomepageMemberSection(HomepageMemberSection::defaultAttributes());
        $registrationPage = RegistrationPageContent::query()->first()
            ?? new RegistrationPageContent(RegistrationPageContent::defaultAttributes());

        return view('backend.member.index', compact('members', 'memberSection', 'registrationPage'));
    }

    public function adminCreate()
    {
        $member = new Member();
        $member->is_homepage_visible = true;
        $member->homepage_order = 0;

        return view('backend.member.form', compact('member'));
    }

    public function adminStore(Request $request)
    {
        $data = $request->validate($this->adminMemberRules());
        $member = new Member();

        $this->fillAdminMember($member, $data);
        $member->password = Hash::make($data['password']);
        $this->storeMemberUpload($request->file('image'), $member, 'image', 'Frontend/assets/img/memberimage');
        $this->storeMemberUpload($request->file('visiting_card'), $member, 'visiting_card', 'Frontend/assets/img/visitingcardimage');
        $member->save();

        return redirect()->route('member.index')->with('success', 'Member created successfully.');
    }

    public function updateHomepageSection(Request $request)
    {
        $data = $request->validate([
            'eyebrow' => 'required|string|max:80',
            'heading' => 'required|string|max:120',
            'highlight' => 'required|string|max:80',
            'description' => 'nullable|string|max:1000',
            'button_label' => 'required|string|max:80',
            'display_count' => 'required|integer|min:1|max:12',
            'is_visible' => 'sometimes|boolean',
        ]);
        $data['is_visible'] = $request->boolean('is_visible');

        $section = HomepageMemberSection::query()->first() ?? new HomepageMemberSection();
        $section->fill($data);
        $section->save();

        return redirect()->route('member.index')->with('success', 'Homepage members section updated.');
    }

    public function updateRegistrationPageContent(Request $request)
    {
        $data = $request->validate([
            'eyebrow' => 'required|string|max:80',
            'heading' => 'required|string|max:120',
            'highlight' => 'required|string|max:80',
            'description' => 'required|string|max:1000',
            'form_heading' => 'required|string|max:120',
            'submit_label' => 'required|string|max:80',
            'privacy_note' => 'nullable|string|max:255',
        ]);

        $registrationPage = RegistrationPageContent::query()->first()
            ?? new RegistrationPageContent();
        $registrationPage->fill($data);
        $registrationPage->save();

        return redirect()->route('member.index')->with('success', 'Registration page content updated.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['bloods'] = [
            'A+'    => 'A+',
            'A-'   => 'A-',
            'B+'   => 'B+',
            'B-'   => 'B-',
            'AB+'   => 'AB+',
            'AB-'     => 'AB-',
            'O+'    => 'O+',
            'O-'      => 'O-',
        ];
        $data['batchs'] = [
            '1st'  => '1st',
            '2nd'  => '2nd',
            '3rd'  => '3rd',
            '4th'  => '4th',
            '5th'  => '5th',
            '6th'  => '6th',
            '7th'  => '7th',
            '8th'  => '8th',
            '9th'  => '9th',
            '10th' => '10th',
            '11th' => '11th',
            '12th' => '12th',
            '13th' => '13th',
            '14th' => '14th',
            '15th' => '15th',
            '16th' => '16th',
            '17th' => '17th',
            '18th' => '18th',
            '19th' => '19th',
            '20th' => '20th',
            '21st' => '21st',
            '22nd' => '22nd',
            '23rd' => '23rd',
            '24th' => '24th',
            '25th' => '25th',
            '26th' => '26th',
            '27th' => '27th',
            '28th' => '28th',
            '29th' => '29th',
            '30th' => '30th',
            '31st' => '31st',
            '32nd' => '32nd',
            '33rd' => '33rd',
            '34th' => '34th',
            '35th' => '35th',
            '36th' => '36th',
            '37th' => '37th',
            '38th' => '38th',
            '39th' => '39th',
            '40th' => '40th',
        ];
        $data['areas'] = [
            'Dhaka Division' => [
                'Dhaka',
                'Faridpur',
                'Gazipur',
                'Gopalganj',
                'Kishoreganj',
                'Madaripur',
                'Manikganj',
                'Munshiganj',
                'Narayanganj',
                'Narsingdi',
                'Rajbari',
                'Shariatpur',
                'Tangail'
            ],
            'Chattogram Division' => [
                'Bandarban',
                'Brahmanbaria',
                'Chandpur',
                'Chattogram',
                'Cox’s Bazar',
                'Cumilla',
                'Feni',
                'Khagrachhari',
                'Lakshmipur',
                'Noakhali',
                'Rangamati'
            ],
            'Rajshahi Division' => [
                'Bogra',
                'Joypurhat',
                'Naogaon',
                'Natore',
                'Chapainawabganj',
                'Pabna',
                'Rajshahi',
                'Sirajganj'
            ],
            'Khulna Division' => [
                'Bagerhat',
                'Chuadanga',
                'Jessore',
                'Jhenaidah',
                'Khulna',
                'Kushtia',
                'Magura',
                'Meherpur',
                'Narail',
                'Satkhira'
            ],
            'Sylhet Division' => [
                'Habiganj',
                'Moulvibazar',
                'Sunamganj',
                'Sylhet'
            ],
            'Barishal Division' => [
                'Barguna',
                'Barishal',
                'Bhola',
                'Jhalokati',
                'Patuakhali',
                'Pirojpur'
            ],
            'Rangpur Division' => [
                'Dinajpur',
                'Gaibandha',
                'Kurigram',
                'Lalmonirhat',
                'Nilphamari',
                'Panchagarh',
                'Rangpur',
                'Thakurgaon'
            ],
            'Mymensingh Division' => [
                'Jamalpur',
                'Mymensingh',
                'Netrokona',
                'Sherpur'
            ],
        ];
        $data['registrationPage'] = RegistrationPageContent::query()->first()
            ?? new RegistrationPageContent(RegistrationPageContent::defaultAttributes());

        return view('frontend.member.memberregister', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'organization' => 'required',
            // 'position' => 'required',
            'batch_group' => 'required',
            'blood_group' => 'required',
            // 'present_address' => 'required',
            // 'permanent_address' => 'required',
            // 'career_start' => 'required',
            // 'area' => 'required',
            // 'email' => 'required',
            // 'phone' => 'required',
            // 'facebook_id' => 'required',
            // 'linkdin_id' => 'required',
            // 'job_type' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'visiting_card' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'login_email' => 'required|email|unique:members,login_email',
            'password' => 'required',
        ]);
        $members = new Member();
        $members->name = $request->name;
        // $members->bim_id = $request->bim_id;
        $members->organization = $request->organization;
        $members->position = $request->position;
        $members->batch_group = $request->batch_group;
        $members->blood_group = $request->blood_group;
        $members->present_address = $request->present_address;
        $members->permanent_address = $request->permanent_address;
        $members->career_start = $request->career_start;
        $members->area = $request->area;
        $members->email = $request->email;
        $members->phone = $request->phone;
        $members->job_type = $request->job_type;
        $members->facebook_id = $request->facebook_id;
        $members->linkdin_id = $request->linkdin_id;
        $members->login_email = $request->login_email;
        $members->password = Hash::make($request->password);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('Frontend/assets/img/memberimage'), $imageName);
            $members->image = $imageName;
        }
        if ($request->hasFile('visiting_card')) {
            $image = $request->file('visiting_card');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('Frontend/assets/img/visitingcardimage'), $imageName);
            $members->visiting_card = $imageName;
        }
        $members->save();
        return redirect()->back()->with('success', 'Registration Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'area' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($filters['q'] ?? '');
        $selectedArea = $filters['area'] ?? '';

        $query = Member::query();
        if ($search !== '') {
            $query->where(function ($memberQuery) use ($search) {
                $term = '%' . $search . '%';
                $memberQuery->where('name', 'like', $term)
                    ->orWhere('organization', 'like', $term)
                    ->orWhere('position', 'like', $term);
            });
        }
        if ($selectedArea !== '') {
            $query->where('area', $selectedArea);
        }

        $members = $query->orderBy('name')->paginate(12)->withQueryString();
        $totalMembers = Member::query()->count();
        $organizationCount = Member::query()
            ->whereNotNull('organization')
            ->where('organization', '<>', '')
            ->distinct()
            ->count('organization');
        $areaCount = Member::query()
            ->whereNotNull('area')
            ->where('area', '<>', '')
            ->distinct()
            ->count('area');
        $areas = Member::query()
            ->whereNotNull('area')
            ->where('area', '<>', '')
            ->distinct()
            ->orderBy('area')
            ->pluck('area');

        return view('frontend.member.membershow', compact(
            'members',
            'totalMembers',
            'organizationCount',
            'areaCount',
            'areas',
            'search',
            'selectedArea'
        ));
    }

    public function memberdetails($id)
    {
        $memberdetails = Member::findOrFail($id);
        return view('frontend.member.memberdetails', compact('memberdetails'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $member = Member::findOrFail($id);

        return view('backend.member.form', compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $member = Member::findOrFail($id);
        $data = $request->validate($this->adminMemberRules($member));

        $this->fillAdminMember($member, $data);
        if ($request->filled('password')) {
            $member->password = Hash::make($data['password']);
        }
        $oldImage = $this->storeMemberUpload($request->file('image'), $member, 'image', 'Frontend/assets/img/memberimage');
        $oldVisitingCard = $this->storeMemberUpload(
            $request->file('visiting_card'),
            $member,
            'visiting_card',
            'Frontend/assets/img/visitingcardimage'
        );
        $member->save();
        $this->deleteMemberUpload($oldImage, 'Frontend/assets/img/memberimage');
        $this->deleteMemberUpload($oldVisitingCard, 'Frontend/assets/img/visitingcardimage');

        return redirect()->route('member.index')->with('success', 'Member updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */

    public function memberloginform()
    {
        return view('frontend.member.memberlogin');
    }
    public function memberlogin(Request $request)
    {

        $credentials = $request->only('login_email', 'password');

        if (Auth::guard('member')->attempt($credentials)) {

            return redirect()->route('front.home');
        }
        return redirect()->back()->with('error', 'Invalid credentials');
    }

    public function memberlogout()
    {
        Auth::guard('member')->logout();
        return redirect()->route('front.home');
    }
    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();
        $this->deleteMemberUpload($member->image, 'Frontend/assets/img/memberimage');
        $this->deleteMemberUpload($member->visiting_card, 'Frontend/assets/img/visitingcardimage');

        return redirect()->route('member.index')->with('success', 'Member deleted successfully.');
    }

    private function adminMemberRules(?Member $member = null): array
    {
        $loginEmailRule = Rule::unique('members', 'login_email');
        if ($member) {
            $loginEmailRule->ignore($member);
        }

        return [
            'name' => 'required|string|max:255',
            'bim_id' => 'nullable|string|max:255',
            'member_code' => 'nullable|string|max:255',
            'organization' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'batch_group' => 'nullable|string|max:255',
            'blood_group' => 'nullable|string|max:20',
            'present_address' => 'nullable|string|max:2000',
            'permanent_address' => 'nullable|string|max:2000',
            'career_start' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'facebook_id' => 'nullable|string|max:255',
            'linkdin_id' => 'nullable|string|max:255',
            'job_type' => 'nullable|string|max:255',
            'login_email' => [
                'required',
                'email',
                'max:255',
                $loginEmailRule,
            ],
            'password' => $member ? 'nullable|string|min:8' : 'required|string|min:8',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'visiting_card' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'is_homepage_visible' => 'sometimes|boolean',
            'homepage_order' => 'required|integer|min:0|max:65535',
        ];
    }

    private function fillAdminMember(Member $member, array $data): void
    {
        foreach ([
            'name',
            'bim_id',
            'member_code',
            'organization',
            'position',
            'batch_group',
            'blood_group',
            'present_address',
            'permanent_address',
            'career_start',
            'experience',
            'area',
            'email',
            'phone',
            'facebook_id',
            'linkdin_id',
            'job_type',
            'login_email',
            'homepage_order',
        ] as $field) {
            $member->{$field} = $data[$field] ?? null;
        }

        $member->is_homepage_visible = (bool) ($data['is_homepage_visible'] ?? false);
    }

    private function storeMemberUpload(?UploadedFile $upload, Member $member, string $field, string $directory): ?string
    {
        if (!$upload) {
            return null;
        }

        $targetDirectory = public_path($directory);
        File::ensureDirectoryExists($targetDirectory);
        $oldFilename = $member->{$field};
        $filename = Str::uuid()->toString() . '.' . $upload->extension();
        $upload->move($targetDirectory, $filename);

        $member->{$field} = $filename;

        return $oldFilename;
    }

    private function deleteMemberUpload(?string $filename, string $directory): void
    {
        if (!$filename || basename($filename) !== $filename) {
            return;
        }

        $path = public_path($directory . DIRECTORY_SEPARATOR . $filename);
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
