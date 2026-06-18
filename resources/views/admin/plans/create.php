<?php $pageTitle = 'Create Plan'; include __DIR__ . '/../layouts/app.php'; ?>

<div class="max-w-2xl">
  <div class="flex items-center gap-3 mb-6">
    <a href="/admin/plans" class="text-slate-400 hover:text-slate-600">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <h2 class="text-xl font-bold text-slate-800">Create Subscription Plan</h2>
  </div>

  <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
    <form method="POST" action="/admin/plans" class="space-y-4">
      <?= \App\Core\CSRF::field() ?>
      <div class="grid grid-cols-2 gap-4">
        <div class="col-span-2">
          <label class="block text-sm font-medium text-slate-700 mb-1">Plan Name *</label>
          <input type="text" name="plan_name" required class="form-input" placeholder="e.g. Enterprise">
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Price (৳) *</label>
          <input type="number" name="price" step="0.01" min="0" required class="form-input" placeholder="0.00">
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Duration (Days) *</label>
          <input type="number" name="duration_days" min="1" required class="form-input" placeholder="30">
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">AI Message Limit *</label>
          <input type="number" name="ai_message_limit" required class="form-input" placeholder="1000">
          <p class="text-xs text-slate-400 mt-1">-1 for unlimited</p>
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Facebook Page Limit *</label>
          <input type="number" name="page_limit" required class="form-input" placeholder="1">
          <p class="text-xs text-slate-400 mt-1">-1 for unlimited</p>
        </div>
        <div class="col-span-2">
          <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
          <select name="status" class="form-input">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
      </div>
      <div class="flex gap-3 pt-4">
        <button type="submit" class="btn-primary">Create Plan</button>
        <a href="/admin/plans" class="px-4 py-2 text-sm bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 border border-transparent">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
