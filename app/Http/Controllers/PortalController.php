<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Organization;
use App\Models\Event;

class PortalController extends Controller
{
    public function index()
    {
        $organizations = Organization::orderBy('name')->get();

        return view('portal.index', [
            'organizations' => $organizations,
        ]);
    }

    // routes/web.php の {org} を受けるので、第2引数に $org を持たせる
    public function orgHome(Request $request, string $org)
    {
        // ResolveOrganization ミドルウェア等で入れている想定
        /** @var \App\Models\Organization|null $orgModel */
        $orgModel = $request->attributes->get('organization');

        // 念のため、無い場合はslugから引く（落ちない保険）
        if (!$orgModel) {
            $orgModel = Organization::where('slug', $org)->firstOrFail();
        }

        $event = Event::where('organization_id', $orgModel->id)
            ->latest()
            ->first();

        if (!$event) {
            // アクティブイベントがまだ無い場合の表示（とりあえずでOK）
            return response('No active event.', 200);
        }


        
        // /ohsho 配下でも壊れない（route() が面倒を見てくれる）
        return redirect()->route('event.home', [
            'org' => $org,
            'event' => $event->slug,
        ]);
        

               
    }
}