<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Slide;
use App\Models\Product;
use App\Models\Category;
use App\Models\Contact;
use App\Models\About;
use App\Models\Actual;
use App\Models\Bloq;
use App\Models\Banner;
use App\Models\CampaignProduct;
use App\Models\Branch;
use App\Models\Client;
use App\Models\Delivery;
use App\Models\WeeklyCampaign;
use App\Models\WeeklyCampaignProduct;

class MainController extends Controller
{
    public function under()
    {
        return view('web.under');
    }

    public function index()
    {
        $brands = Brand::orderBy('id', 'desc')->get();
        $slides = Slide::orderBy('id', 'desc')->limit(5)->get();
        $products = Product::orderBy('id', 'desc')->limit(4)->get();
        $categories = Category::orderBy('id', 'desc')->get();
        $contact = Contact::where('id', 1)->first();
        $actuals = Actual::orderBy('id', 'desc')->get();
        $blogs = Bloq::orderBy('id', 'desc')->limit(4)->get();
        $banners = Banner::orderBy('id', 'desc')->limit(4)->get();
        $weekly = WeeklyCampaign::orderBy('id', 'desc')->get();
        $endirims = Product::whereNotNull('discounted_price')->orderBy('id', 'desc')->limit(4)->get();

        $popular_categories = Category::whereIn('id', [
            17, 16, 15, 14, 13,
            12, 11, 9, 8, 7
        ])->orderBy('id', 'desc')->get();

        return view('web.index', [
            'title' => 'Foam Market',
            'brands' => $brands,
            'slides' => $slides,
            'products' => $products,
            'categories' => $categories,
            'contact' => $contact,
            'actuals' => $actuals,
            'blogs' => $blogs,
            'banners' => $banners,
            'popular_categories' => $popular_categories,
            'weekly' => $weekly,
            'endirims' => $endirims
        ]);
    }

    public function catalogue()
    {
        $categories = Category::orderBy('id', 'desc')->get();
        $contact = Contact::where('id', 1)->first();

        return view('web.catalogue', [
            'title' => 'Kataloq',
            'categories' => $categories,
            'contact' => $contact,
        ]);
    }

    public function blogs()
    {
        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();
        $items = Bloq::orderBy('id', 'desc')->paginate(10);

        return view('web.blogs', [
            'title' => 'Əlaqə',
            'contact' => $contact,
            'categories' => $categories,
            'items' => $items
        ]);
    }

    public function contact()
    {
        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();
        $branches = Branch::orderBy('id', 'desc')->get();

        return view('web.contact', [
            'title' => 'Əlaqə',
            'contact' => $contact,
            'categories' => $categories,
            'branches' => $branches 
        ]);
    }

    public function about()
    {
        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();
        $about = About::where('id', 1)->first();
        
        return view('web.about', [
            'title' => 'Əlaqə',
            'contact' => $contact,
            'categories' => $categories,
            'about' => $about,
        ]);
    }

    public function delivery()
    {
        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();
        $branches = Branch::orderBy('id', 'desc')->get();
        $delivery = Delivery::where('id', 1)->first();

        return view('web.delivery', [
            'title' => 'Çatdırılma',
            'contact' => $contact,
            'categories' => $categories,
            'branches' => $branches ,
            'item' => $delivery
        ]);
    }

    public function policy()
    {
        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();

        return view('web.policy', [
            'title' => 'Məxfilik siyasəti',
            'contact' => $contact,
            'categories' => $categories
        ]);
    }

    public function contract()
    {
        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();

        return view('web.contract', [
            'title' => 'İstifadəçi şərtləri',
            'contact' => $contact,
            'categories' => $categories
        ]);
    }

    public function blog(int $blog_id)
    {
        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();
        $blog = Bloq::where('id', $blog_id)->first();

        return view('web.blog', [
            'title' => $blog->title,
            'contact' => $contact,
            'categories' => $categories,
            'item' => $blog
        ]);
    }

    public function campaign(int $campaign_id)
    {
        $items = CampaignProduct::with([
            'product'
        ])->where('campaign_id', $campaign_id)->get();

        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();

        return view('web.campaign', [
            'title' => 'Məhsullar',
            'items' => $items,
            'contact' => $contact,
            'categories' => $categories,
        ]);
    }

    public function getWeeklyCampaign(int $weekly_campaign_id)
    {
        $items = WeeklyCampaignProduct::with([
            'product'
        ])->where('weekly_campaign_id', $weekly_campaign_id)->get();

        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();

        return view('web.campaign', [
            'title' => 'Məhsullar',
            'items' => $items,
            'contact' => $contact,
            'categories' => $categories,
        ]);
    }

    public function clients()
    {
        $contact = Contact::where('id', 1)->first();
        $categories = Category::orderBy('id', 'desc')->get();

        $items = Client::orderBy('id', 'desc')->get();

        return view('web.clients', [
            'title' => 'Müştərilər',
            'items' => $items,
            'contact' => $contact,
            'categories' => $categories,
        ]);
    }
}
