<?php
namespace App\Http\Controllers\landing;

use App\Helpers\helper;
use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Areas;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\City;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\Features;
use App\Models\Privacypolicy;
use App\Models\Product;
use App\Models\Promotionalbanner;
use App\Models\RefundPrivacypolicy;
use App\Models\Service;
use App\Models\Subscriber;
use App\Models\Team;
use App\Models\Terms;
use App\Models\Testimonials;
use App\Models\User;
use Config;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Lunaweb\RecaptchaV3\Facades\RecaptchaV3;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where('status', 1)->orderBy('id')->get();

        $banners         = Banner::orderBy('reorder_id', 'ASC')->get();
        $feature         = Features::latest()->first();
        $gallerySections = Category::with('galleryImages')
            ->whereHas('galleryImages')
            ->get();

        $testimonials = Testimonials::latest()->get();
        $faqs         = Faq::latest()->get();
            $services = Service::all(); 

            $blogs = Blog::latest()->take(3)->get();

            $teams = Team::where('status',1)->latest()->get();

        return view('frontend.main', compact('products', 'banners', 'feature', 'gallerySections', 'testimonials', 'faqs','services','blogs','teams'));
    }
    

//     public function teamDetail($slug)
// {
//     $team = Team::where('slug', $slug)
//                 ->where('status', 1)
//                 ->firstOrFail();

//     $otherTeams = Team::where('id', '!=', $team->id)
//                       ->where('status', 1)
//                       ->latest()
//                       ->take(5)
//                       ->get();

//     return view('frontend.team-detail', compact('team', 'otherTeams'));
// }
    
    
        // Method
    // public function loadMoreProducts(Request $request){
    //     $page     = $request->get('page', 1);
    //     $perPage  = 3;
    //     $products = Product::paginate($perPage, ['*'], 'page', $page);
    //     $html = view('frontend.partials.product-card', ['products' => $products])->render();
    //     return response()->json([
    //         'html'    => $html,
    //         'hasMore' => $products->hasMorePages()
    //     ]);
    // }
    
    
   public function loadMoreProducts(Request $request)
{
    $offset = (int) $request->get('offset', 6);
    
    // Agar offset 0 aaye toh 6 se shuru karo
    if($offset < 6) $offset = 6;
    
    $limit  = (int) $request->get('limit', 3);

    $totalProducts = Product::where('status', 1)->count();

    $products = Product::where('status', 1)
        ->orderBy('id')
        ->skip($offset)
        ->take($limit)
        ->get();

    $html = view('frontend.partials.product-card', [
        'products' => $products
    ])->render();

    $newOffset = $offset + $products->count();

    return response()->json([
        'html'      => $html,
        'count'     => $products->count(),
        'newOffset' => $newOffset,
        'hasMore'   => $newOffset < $totalProducts,
    ]);
}



     public function quote() {
        return view('landing.contact');
    }

    public function productDetail($slug)
    {
        $product = Product::with('images')
            ->where('slug', $slug)
            ->firstOrFail();
        $testimonials = Testimonials::latest()->get();
        $faqs         = Faq::latest()->get();

        return view('frontend.product-detail', compact('product', 'testimonials', 'faqs'));
    }

    public function emailsubscribe(Request $request)
    {
        try {
            $subscribe            = new Subscriber;
            $subscribe->vendor_id = '1';
            $subscribe->email     = $request->email;
            $subscribe->save();
            return redirect()->back()->with('success', trans('messages.success'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', trans('messages.wrong'));
        }
    }

    public function inquiry(Request $request)
    {

        if (helper::appdata('')->recaptcha_version == 'v2') {

            $request->validate([
                'g-recaptcha-response' => 'required',
            ], [
                'g-recaptcha-response.required' => 'The g-recaptcha-response field is required.',
            ]);
        }

        if (helper::appdata('')->recaptcha_version == 'v3') {
            $score = RecaptchaV3::verify($request->get('g-recaptcha-response'), 'contact');
            if ($score <= helper::appdata('')->score_threshold) {
                return redirect()->back()->with('error', 'You are most likely a bot');
            }
        }

        $newinquiry            = new Contact;
        $newinquiry->vendor_id = '1';
        $newinquiry->name      = $request->first_name . " " . $request->last_name;
        $newinquiry->email     = $request->emaill;
        $newinquiry->mobile    = $request->mobile;
        $newinquiry->message   = $request->message;
        $newinquiry->save();
        $vendordata = User::where('id', 1)->first();
        $emaildata  = helper::emailconfigration($vendordata->id);
        Config::set('mail', $emaildata);
        helper::vendor_contact_data($vendordata->name, $vendordata->email, $request->name, $request->email, $request->mobile, $request->message);
        return redirect()->back()->with('success', trans('messages.success'));
    }

    public function contact(Request $request)
    {
        return view('landing.contact');
    }
    public function contactSave(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'name'        => 'required|string|max:255',

            'email'       => 'required|email|max:255',

            'phone'       => 'required|max:15',

            'requirement' => 'required|max:255',

            'message'     => 'required|string',

        ]);

        if ($validator->fails()) {

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Contact::create([

            'name'        => $request->name,

            'email'       => $request->email,

            'mobile'      => $request->phone,

            'requirement' => $request->requirement,

            'message'     => $request->message,

        ]);

        return redirect()->back()
            ->with('success', 'Your message has been sent successfully.');
    }
     public function export()
    {
        
        return view('landing.export');
    }

    public function ourclints()
    {
        return view('landing.ourclints');
    }

    public function blogs()
    {
        $blogs = Blog::latest()->get();
        return view('landing.blog_list', compact('blogs'));
    }

    public function blogs_details($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();

        $recentBlogs = Blog::where('id', '!=', $blog->id)
            ->latest()
            ->take(5)
            ->get();

        return view('landing.blog_details', compact('blog', 'recentBlogs'));
    }

    public function application()
    {

        return view('landing.application');
    }

    public function privacy_policy(Request $request)
    {
        $privacy_policy = Privacypolicy::where('vendor_id', '1')->first();
        if (! $privacy_policy) {
            $privacy_policy = (object) ['content' => '<p>Privacy policy not set up yet. Please add from admin panel.</p>'];
        }
        return view('landing.privacy_policy', compact('privacy_policy'));
    }

     public function about_us(Request $request)
    {
        
        $products = Product::where('status', 1)
            ->latest()
            ->paginate(9);

        return view('landing.about_us', compact('products'));
    }

    public function refund_policy(Request $request)
    {
        $refund_policy = RefundPrivacypolicy::where('vendor_id', '1')->first();
        if (! $refund_policy) {
            $refund_policy = (object) ['content' => '<p>Refund policy not set up yet. Please add from admin panel.</p>'];
        }
        return view('landing.refund_policy', compact('refund_policy'));
    }

    public function terms_condition(Request $request)
    {
        $terms_condition = Terms::where('vendor_id', '1')->first();
        if (! $terms_condition) {
            $terms_condition = (object) ['content' => '<p>Terms not set up yet. Please add from admin panel.</p>'];
        }
        return view('landing.terms_condition', compact('terms_condition'));
    }

    public function allstores(Request $request)
    {

        $cities  = City::where('is_deleted', 2)->where('is_available', 1)->orderBy('reorder_id')->get();
        $banners = Promotionalbanner::with('vendor_info')->orderBy('reorder_id')->get();
        $stores  = User::where('type', 2);
        if ($request->country == "" && $request->city == "" && $request->stores == "") {
            $stores = $stores;
        }
        $city_name = "";
        if ($request->has('city') && $request->city != "") {
            $city   = City::select('id')->where('name', $request->city)->first();
            $stores = $stores->where('city_id', $city->id);
        }
        if ($request->has('area') && $request->area != "") {
            $area      = Areas::where('area', $request->area)->first();
            $stores    = $stores->where('area_id', $area->id);
            $area_name = $area->area;
        }
        if ($request->has('store') && $request->store != "") {
            $store  = StoreCategory::where('name', $request->store)->first();
            $stores = $stores->where('store_id', $store->id);

        }
        if ($stores != null) {
            $stores = $stores->paginate(12);
        }

        return view('landing.store_list', compact('cities', 'stores', 'city_name', 'banners'));
    }

    public function faqs()
    {
        $allfaqs = Faq::where('vendor_id', '1')->orderBy('reorder_id')->get();
        if ($allfaqs->isEmpty()) {
            $allfaqs = collect([]);
        }
        return view('landing.faqs', compact('allfaqs'));
    }
}
