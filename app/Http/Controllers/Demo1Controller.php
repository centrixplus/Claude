<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\VicidialUser;
use Illuminate\Support\Facades\DB;

class Demo1Controller extends Controller
{
    public function index(Request $request){
        $users = VicidialUser::select('user', 'full_name')
                            ->orderBy('user', 'asc')
                            ->get();
        
        try {
            // Build query for calls
            $query = DB::connection('mysql2')->table('call_log')
                        ->select(
                            'uniqueid',
                            'channel',
                            'type',
                            'extension',
                            'number_dialed',
                            'caller_code',
                            'start_time',
                            'end_time',
                            'length_in_sec',
                            'length_in_min'
                        );
            
            // Apply date filter if provided
            if ($request->has('date') && $request->date) {
                $query->whereDate('start_time', $request->date);
            }
            
            // Apply month filter if provided
            if ($request->has('month') && $request->month) {
                $monthYear = explode('-', $request->month);
                if (count($monthYear) == 2) {
                    $query->whereYear('start_time', $monthYear[0])
                          ->whereMonth('start_time', $monthYear[1]);
                }
            }
            
            // Get last 50 calls ordered by start_time descending
            $calls = $query->orderBy('start_time', 'desc')
                           ->limit(50)
                           ->get();
            
            // Calculate statistics - ensure calls is a collection
            if (!$calls || !is_object($calls)) {
                $calls = collect([]);
            }
            
            $stats = [];
            $stats['total_calls'] = $calls->count();
            $stats['total_duration'] = $calls->sum('length_in_sec');
            $stats['avg_duration'] = $calls->count() > 0 ? round($calls->avg('length_in_sec'), 2) : 0;
            $stats['longest_call'] = $calls->count() > 0 ? $calls->max('length_in_sec') : 0;
            
            // Get call type breakdown
            $callTypes = $calls->groupBy('type')->map(function($item) {
                return count($item);
            });
            
        } catch (\Exception $e) {
            // If there's an error, return empty data
            $calls = collect([]);
            $stats = [
                'total_calls' => 0,
                'total_duration' => 0,
                'avg_duration' => 0,
                'longest_call' => 0
            ];
            $callTypes = collect([]);
        }
        
        return view('demo1.index', compact('users', 'calls', 'stats', 'callTypes'));
    }
}
