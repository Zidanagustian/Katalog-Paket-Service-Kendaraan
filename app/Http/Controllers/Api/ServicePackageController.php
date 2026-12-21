<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServicePackageRequest;
use App\Http\Requests\UpdateServicePackageRequest;
use App\Http\Resources\ServicePackageResource;
use App\Models\ServicePackage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ServicePackageController extends Controller
{
    /**
     * Daftar paket servis dengan pagination 10 per halaman.
     */
    public function index(): AnonymousResourceCollection
    {
        $packages = ServicePackage::latest()->paginate(10);

        return ServicePackageResource::collection($packages);
    }

    /**
     * Detail satu paket servis (route model binding).
     */
    public function show(ServicePackage $servicePackage): ServicePackageResource
    {
        return new ServicePackageResource($servicePackage);
    }

    /**
     * Tambah paket servis baru.
     */
    public function store(StoreServicePackageRequest $request): JsonResponse
    {
        $package = ServicePackage::create($request->validated());

        return (new ServicePackageResource($package))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Update paket servis.
     * PUT wajib kirim semua field; PATCH boleh sebagian (lihat UpdateServicePackageRequest).
     */
    public function update(UpdateServicePackageRequest $request, ServicePackage $servicePackage): ServicePackageResource
    {
        $servicePackage->update($request->validated());

        return new ServicePackageResource($servicePackage);
    }

    /**
     * Hapus paket servis (204 tanpa body).
     */
    public function destroy(ServicePackage $servicePackage): Response
    {
        $servicePackage->delete();

        return response()->noContent();
    }
}
