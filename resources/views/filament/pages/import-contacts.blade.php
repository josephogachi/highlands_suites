<x-filament-panels::page>
<style>
  .hs-box{border:1px solid rgba(128,128,128,.3);border-radius:12px;padding:1.25rem;margin-bottom:1.25rem}
  .hs-box h3{font-weight:600;margin-bottom:.5rem}
  .hs-muted{opacity:.7;font-size:.9rem}
  .hs-in{padding:.4rem .6rem;border:1px solid rgba(128,128,128,.4);border-radius:8px;background:transparent;color:inherit;width:100%;font:inherit}
  .hs-tbl{width:100%;border-collapse:collapse;font-size:.92rem}
  .hs-tbl th,.hs-tbl td{text-align:left;padding:.35rem .4rem;border-bottom:1px solid rgba(128,128,128,.25)}
  .hs-tag{font-size:.75rem;border-radius:999px;padding:.1rem .55rem;border:1px solid rgba(128,128,128,.4)}
  .hs-scroll{overflow-x:auto;max-height:28rem}
</style>

<div class="hs-box">
  <h3>1. Choose a file</h3>
  <p class="hs-muted">A CSV file works best: put each person on a row with columns such as Name, Email, Phone and Company. A PDF also works: we read every email address and the name written next to it. You can check and correct everything before it is saved.</p>
  <input type="file" wire:model="file" accept=".csv,.txt,.pdf" style="margin-top:.75rem">
  <p wire:loading wire:target="file" class="hs-muted">Reading the file...</p>
  @if ($problem)<p style="color:#b3261e;margin-top:.5rem">{{ $problem }}</p>@endif
</div>

@if ($rows)
<div class="hs-box">
  <h3>2. Check the list ({{ count($rows) }} people)</h3>
  <p class="hs-muted">Fix any name that was read wrongly, and remove people you do not want. Rows marked "Already on the list" are updated, not duplicated.</p>

  <div style="display:grid;gap:.75rem;margin:1rem 0;max-width:28rem">
    <label>Add them to this group
      <input class="hs-in" type="text" wire:model="group" list="hs-groups" placeholder="For example Corporate clients">
      <datalist id="hs-groups">@foreach ($this->groups() as $g)<option value="{{ $g }}">@endforeach</datalist>
    </label>
  </div>

  <div class="hs-scroll">
    <table class="hs-tbl">
      <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Company</th><th></th><th></th></tr></thead>
      @foreach ($rows as $i => $row)
        <tr wire:key="row-{{ $i }}-{{ $row['email'] }}">
          <td><input class="hs-in" type="text" wire:model.blur="rows.{{ $i }}.name"></td>
          <td><input class="hs-in" type="text" wire:model.blur="rows.{{ $i }}.email"></td>
          <td><input class="hs-in" type="text" wire:model.blur="rows.{{ $i }}.phone"></td>
          <td><input class="hs-in" type="text" wire:model.blur="rows.{{ $i }}.company"></td>
          <td>@if ($row['exists'])<span class="hs-tag">Already on the list</span>@endif</td>
          <td><button type="button" wire:click="removeRow({{ $i }})" title="Remove" style="cursor:pointer">&times;</button></td>
        </tr>
      @endforeach
    </table>
  </div>

  <label style="display:flex;gap:.6rem;align-items:flex-start;margin:1rem 0">
    <input type="checkbox" wire:model="consent" style="margin-top:.25rem">
    <span>I confirm these people are our guests or clients, or agreed to receive emails from us. Everyone can unsubscribe from every email.</span>
  </label>

  <x-filament::button wire:click="import" wire:loading.attr="disabled">Import {{ count($rows) }} contacts</x-filament::button>
</div>
@endif
</x-filament-panels::page>