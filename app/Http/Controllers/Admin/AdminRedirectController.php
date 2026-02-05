<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRedirectRuleRequest;
use App\Http\Requests\Admin\UpdateRedirectRuleRequest;
use App\Models\RedirectRule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AdminRedirectController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.redirects', [
            'rules' => RedirectRule::query()->latest('updated_at')->paginate(20),
        ]);
    }

    public function store(StoreRedirectRuleRequest $request): RedirectResponse
    {
        RedirectRule::query()->create($request->validated());

        return back()->with('success', 'Aturan redirect berhasil ditambahkan.');
    }

    public function update(UpdateRedirectRuleRequest $request, RedirectRule $rule): RedirectResponse
    {
        $rule->update($request->validated());

        return back()->with('success', 'Aturan redirect berhasil diperbarui.');
    }

    public function destroy(RedirectRule $rule): RedirectResponse
    {
        $rule->delete();

        return back()->with('success', 'Aturan redirect berhasil dihapus.');
    }
}
