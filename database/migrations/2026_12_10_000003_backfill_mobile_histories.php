<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * One-time backfill of mobile_histories from data that already exists:
 *  - "added"    for every mobile (mobiles.created_at)
 *  - "restored" for every row in restores (matched to the mobile by IMEI)
 *  - "sold"     for every mobile that is currently Sold (mobiles.sold_at)
 *
 * Earlier sales that were later restored are not recreated as separate "sold"
 * rows (we can't tell whether they were Sold or Pending, nor when). The restore
 * row keeps the previous buyer and prices, which the history page shows.
 */
class BackfillMobileHistories extends Migration
{
    public function up()
    {
        $now = now();
        $userIdsByName = DB::table('users')->pluck('id', 'name');

        // Match each restore row to a mobile by IMEI. If the same IMEI exists on
        // more than one mobile, pick the latest mobile created before the restore.
        $mobilesByImei = DB::table('mobiles')
            ->select('id', 'imei_number', 'created_at')
            ->orderBy('created_at')
            ->get()
            ->groupBy('imei_number');

        $restoresByMobile = [];
        $restores = DB::table('restores')->orderBy('created_at')->orderBy('id')->get();
        foreach ($restores as $restore) {
            $candidates = $mobilesByImei->get($restore->imei_number);
            if (!$candidates) {
                continue;
            }
            $match = $candidates->filter(function ($m) use ($restore) {
                return $m->created_at <= $restore->created_at;
            })->last() ?? $candidates->first();

            $restoresByMobile[$match->id][] = $restore;
        }

        DB::table('mobiles')->orderBy('id')->chunk(200, function ($mobiles) use ($restoresByMobile, $userIdsByName, $now) {
            $rows = [];

            foreach ($mobiles as $mobile) {
                $mobileRestores = $restoresByMobile[$mobile->id] ?? [];
                $first = $mobileRestores[0] ?? null;

                // Added: cost before the first restore is the original cost. Selling
                // a mobile overwrites selling_price, so the original asking price
                // is only known for mobiles never sold, pending or restored.
                $sellingPriceKnown = !$first && !in_array($mobile->availability, ['Sold', 'Pending'], true);
                $rows[] = $this->row([
                    'mobile_id'     => $mobile->id,
                    'event'         => 'added',
                    'user_id'       => $mobile->original_owner_id ?? $mobile->user_id,
                    'cost_price'    => $first ? $first->old_cost_price : $mobile->cost_price,
                    'selling_price' => $sellingPriceKnown ? $mobile->selling_price : null,
                    'availability'  => 'Available',
                    'occurred_at'   => $mobile->created_at,
                ], $now);

                foreach ($mobileRestores as $restore) {
                    $rows[] = $this->row([
                        'mobile_id'         => $mobile->id,
                        'event'             => 'restored',
                        'user_id'           => $userIdsByName[$restore->restore_by] ?? null,
                        'performed_by_name' => $restore->restore_by,
                        'customer_name'     => $restore->customer_name,
                        'cost_price'        => $restore->new_cost_price,
                        'selling_price'     => $restore->new_selling_price,
                        'old_cost_price'    => $restore->old_cost_price,
                        'old_selling_price' => $restore->old_selling_price,
                        'occurred_at'       => $restore->created_at,
                    ], $now);
                }

                if ($mobile->availability === 'Sold') {
                    $rows[] = $this->row([
                        'mobile_id'     => $mobile->id,
                        'event'         => 'sold',
                        'user_id'       => $mobile->user_id,
                        'customer_name' => $mobile->customer_name,
                        'cost_price'    => $mobile->cost_price,
                        'selling_price' => $mobile->selling_price,
                        'availability'  => 'Sold',
                        'occurred_at'   => $mobile->sold_at ?? $mobile->updated_at,
                    ], $now);
                }
            }

            DB::table('mobile_histories')->insert($rows);
        });
    }

    public function down()
    {
        DB::table('mobile_histories')->where('is_backfilled', true)->delete();
    }

    private function row(array $data, $now)
    {
        return array_merge([
            'user_id'           => null,
            'performed_by_name' => null,
            'customer_name'     => null,
            'cost_price'        => null,
            'selling_price'     => null,
            'old_cost_price'    => null,
            'old_selling_price' => null,
            'availability'      => null,
            'is_backfilled'     => true,
            'created_at'        => $now,
            'updated_at'        => $now,
        ], $data);
    }
}
