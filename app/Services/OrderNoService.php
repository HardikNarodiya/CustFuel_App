<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

// use App\Models\Order;

class OrderNoService
{
    public static function OrderNoGenerate($custid, $cusno)
    {
        //----------------New Logic Implement For Uniuqe Order_No------------------------------------------

        // ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
        $orderno = DB::transaction(function () use ($custid, $cusno) {
            for ($i = 0; $i < 3; $i++) {
                $sequenceRow = DB::table('customer_order_sequences')
                    ->where('customer_id', $custid)
                    ->lockForUpdate()
                    ->first();

                if (!$sequenceRow) {
                    $latestSequence = DB::table('Order_Master')
                        ->selectRaw('SPLIT_PART("Order_No", \'-\', 2) AS order_sequence')
                        ->where('Custid', $custid)
                        ->orderBy('Custid')
                        ->orderByDesc('id')
                        ->limit(1)
                        ->value('order_sequence');
                    // Default to 0 if no Order_Master record exists
                    $newSequence = $latestSequence ? (int) $latestSequence : 0;
                    // Insert only if row does not exist
                    // DB::table('customer_order_sequences')->insert([
                    //     'customer_id' => $custid,
                    //     'sequence_no' => $newSequence,
                    // ]);
                    DB::table('customer_order_sequences')->updateOrInsert(
                        ['customer_id' => $custid],
                        ['sequence_no' => $newSequence]
                    );

                    // Sleep briefly to allow DB commit
                    usleep(100000); // 100ms
                    continue;
                }

                // Update sequence number
                $nextSequence = $sequenceRow->sequence_no + 1;

                DB::table('customer_order_sequences')
                    ->where('customer_id', $custid)
                    ->update(['sequence_no' => $nextSequence]);

                $orderId = $cusno . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

                return $orderId;
            }

            // If retries fail, throw error
            throw new \Exception("Failed to acquire sequence after retries.");
        });

        return $orderno;
    }
}
