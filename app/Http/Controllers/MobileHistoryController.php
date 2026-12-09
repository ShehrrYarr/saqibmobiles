<?php

namespace App\Http\Controllers;

use App\Models\Mobile;
use Illuminate\Http\Request;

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
        $mobile = Mobile::with('mobileName', 'company', 'group', 'user', 'original_owner')->findOrFail($id);

        $histories = $mobile->histories()
            ->with('user')
            ->orderBy('occurred_at')
            ->orderBy('id')
            ->get();

        return view('mobilehistorydetail', compact('mobile', 'histories'));
    }
}
