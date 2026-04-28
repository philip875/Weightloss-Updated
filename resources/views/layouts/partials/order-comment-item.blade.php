<div class="mb-3 note-item">
    <div class="small text-muted">
        {{ $note->created_at->format('M d, Y H:i') }} —
        {{ class_basename($note->commenter_type) }}:
        {{ $note->commenter->name ?? 'Unknown' }}
    </div>
    <div class="note-content">{{ $note->comment }}</div>
</div>
