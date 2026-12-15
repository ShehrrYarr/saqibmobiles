<?php

namespace App\Http\Controllers;

use App\Models\Mobile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Support\FeatureLock;

class MobileHistoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * All mobiles (any shop, any status), searchable.
     */
    public function index(Request $request)
    {
        if (FeatureLock::sellerFeaturesLocked()) {
            return view('mobilehistorylocked');
        }

        $search = trim((string) $request->input('search'));

        $query = Mobile::with('mobileName', 'user', 'original_owner')
            ->withCount('histories')
            ->orderByDesc('created_at');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $like = '%' . $search . '%';
                $q->where('imei_number', 'like', $like)
                    ->orWhere('mobile_name', 'like', $like)
                    ->orWhere('customer_name', 'like', $like)
                    ->orWhere('seller_name', 'like', $like)
                    ->orWhere('seller_phone', 'like', $like)
                    ->orWhereHas('mobileName', function ($q) use ($like) {
                        $q->where('name', 'like', $like);
                    });
            });
        }

        $mobiles = $query->paginate(50)->withQueryString();

        return view('mobilehistory', compact('mobiles', 'search'));
    }

    /**
     * Timeline of one mobile: added -> sold -> restored -> sold ...
     */
    public function show($id)
    {
        if (FeatureLock::sellerFeaturesLocked()) {
            return view('mobilehistorylocked');
        }

        $mobile = Mobile::with('mobileName', 'company', 'group', 'user', 'original_owner')->findOrFail($id);

        $histories = $mobile->histories()
            ->with('user')
            ->orderBy('occurred_at')
            ->orderBy('id')
            ->get();

        return view('mobilehistorydetail', compact('mobile', 'histories'));
    }

    /**
     * Serve a seller picture through Laravel (logged-in users only), so it
     * doesn't depend on the public/storage symlink, which many shared hosts
     * refuse to follow (Apache "403 Forbidden").
     */
    public function picture($id, $index)
    {
        abort_if(FeatureLock::sellerFeaturesLocked(), 403, FeatureLock::MESSAGE);

        $mobile = Mobile::findOrFail($id);
        $pictures = $mobile->seller_pictures ?? [];
        $disk = Storage::disk('public');

        abort_unless(isset($pictures[$index]) && $disk->exists($pictures[$index]), 404);

        return $disk->response($pictures[$index], null, [
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }
}
