<div style="border: 2px solid {{ $type === 'error' ? 'red' : 'green' }}; padding: 10px; margin-bottom: 10px;">
    <strong>{{ ucfirst($type) }}</strong>: {{ $message }}
</div>
