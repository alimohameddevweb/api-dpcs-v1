<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Container;
use Illuminate\Http\Request;

class ContainerController extends Controller
{
    public function show(string $containerNo)
    {
        $container = Container::with('activities')
            ->where('container_no', strtoupper($containerNo))
            ->first();

        if (!$container) {
            return response()->json([
                'success' => false,
                'message' => "Container '$containerNo' introuvable.",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'containerNo' => $container->container_no,
                'manifest'    => $container->manifest_no,
                'vessel'      => $container->vessel_name,
                'berth'       => $container->berth,
                'size'        => $container->size,
                'type'        => $container->type,
                'weight'      => $container->weight . ' kg',
                'status'      => $container->status,
                'arrivalDate' => $container->arrival_date?->format('d/m/Y'),
                'activities'  => $container->activities->map(fn($a) => [
                    'id'    => $a->id,
                    'title' => $a->title,
                    'status'=> $a->status,
                    'date'  => $a->activity_date?->format('Y-m-d H:i'),
                ]),
            ],
        ]);
    }

    public function search(Request $request)
    {
        $request->validate(['q' => 'required|string|min:3']);

        $containers = Container::where('container_no', 'like', '%' . strtoupper($request->q) . '%')
            ->select('id', 'container_no', 'vessel_name', 'status', 'arrival_date')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $containers,
        ]);
    }
}
