<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\ProcessedFile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

class RoasProcessor
{
    /**
     * Processes a CSV file with integrity checks and idempotency.
     * * @param UploadedFile $file
     * @param User $user
     * @return int
     * @throws \Exception
     */
    public function process(UploadedFile $file, User $user): int
    {
        // 1. Idempotency Guard: Generate unique file fingerprint (Fase 0/1)
        $fileHash = hash_file('sha256', $file->getRealPath());

        $alreadyProcessed = ProcessedFile::where('hash', $fileHash)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyProcessed) {
            throw new \Exception("You have already processed this specific file.");
        }

        $count = 0;
        $filePath = $file->getRealPath();

        if (($handle = fopen($filePath, 'r')) !== false) {
            fgetcsv($handle, 1000, ','); // Skip header row

            // 2. Atomic Transaction: (Chaos Ready & use ($user) for Scope)
            DB::transaction(function () use ($handle, &$count, $file, $fileHash, $user) {
                while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                    if (isset($data[0]) && !empty($data[0])) {

                        // Data Mapping with defaults (Strict Typing approach)
                        $spend       = (float) $data[2];
                        $revenue     = (float) $data[3];
                        $clicks      = (int) ($data[4] ?? 0);
                        $impressions = (int) ($data[5] ?? 0);
                        $conversions = (int) ($data[6] ?? 0);

                        // 3. Resilience: Protect metrics from division by zero
                        $roas = $spend > 0 ? ($revenue / $spend) : 0;
                        $cpa  = $conversions > 0 ? ($spend / $conversions) : 0;
                        $ctr  = $impressions > 0 ? (($clicks / $impressions) * 100) : 0;

                        Transaction::create([
                            'id'            => (string) Str::uuid7(),
                            'user_id'       => $user->id, // 🛡️ Property access fixed
                            'campaign_name' => $data[0],
                            'date'          => $data[1],
                            'spend'         => $spend,
                            'revenue'       => $revenue,
                            'clicks'        => $clicks,
                            'impressions'   => $impressions,
                            'conversions'   => $conversions,
                            'roas'          => $roas,
                            'cpa'           => $cpa,
                            'ctr'           => $ctr,
                            'currency'      => $data[7] ?? 'USD',
                        ]);
                        $count++;
                    }
                }

                // 4. Record successful processing (Idempotency Record)
                ProcessedFile::create([
                    'id'             => (string) Str::uuid7(),
                    'hash'           => $fileHash,
                    'file_name'      => $file->getClientOriginalName(),
                    'rows_processed' => $count,
                    'user_id'        => $user->id, // Consistent with injected user
                ]);
            });

            fclose($handle);
        }

        return $count;
    }
}
