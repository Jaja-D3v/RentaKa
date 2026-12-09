<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller; use App\Models\SecurityEvent; use Illuminate\Http\Request; use Illuminate\Validation\Rule;
class SecurityCenterController extends Controller {
 public function index(Request $r) { $events=SecurityEvent::with('user')->when($r->filled('severity'),fn($q)=>$q->where('severity',$r->string('severity')))->when($r->filled('status'),fn($q)=>$q->where('incident_status',$r->string('status')))->when($r->filled('q'),fn($q)=>$q->where(fn($x)=>$x->where('event_type','like','%'.$r->string('q').'%')->orWhere('reason','like','%'.$r->string('q').'%')))->latest()->paginate(25)->withQueryString(); return view('super-admin.security',compact('events')); }
 public function update(Request $r, SecurityEvent $event) { $d=$r->validate(['incident_status'=>['required',Rule::in(['open','investigating','resolved','false_positive'])],'investigation_notes'=>'nullable|string|max:2000']); $event->update($d+($d['incident_status']==='resolved'?['resolved_by'=>$r->user()->id,'resolved_at'=>now()]:[])); return back()->with('status','Incident status updated.'); }
}
