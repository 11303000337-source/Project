@extends('layouts.seller')

@section('title', 'Support / Messages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Support / Messages</h3>
    <div class="btn-group btn-group-sm" role="group" aria-label="Support tabs">
        <button class="btn btn-outline-primary active" id="support-all" onclick="toggleSupportTab('all')">All</button>
        <button class="btn btn-outline-primary" id="support-unread" onclick="toggleSupportTab('unread')">Unread <span class="badge bg-danger" id="unread-count">0</span></button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div id="support-all-tab">
    <div class="card mb-3 p-3">
        <div class="d-flex justify-content-between align-items-center">
            <h6>Admin Support (Online)</h6>
            <small class="text-muted">Today</small>
        </div>
        <p class="mb-0">Your product Blue Sneakers was rejected due to unclear images. Please upload better photos and video.</p>

        <form method="POST" action="{{ route('seller.support.reply') }}" class="mt-3">
            @csrf
            <input type="hidden" name="message_id" value="1">
            <div class="mb-2">
                <textarea name="reply" class="form-control" rows="3" placeholder="Reply to this message..."></textarea>
            </div>
            <button type="submit" class="btn btn-sm btn-primary">Send Reply</button>
        </form>
    </div>
    <div class="card mb-3 p-3">
        <div class="d-flex justify-content-between align-items-center">
            <h6>Admin Support</h6>
            <small class="text-muted">Yesterday</small>
        </div>
        <p class="mb-0">Payment verification completed for ORD-1025. Please ship the item as soon as possible.</p>

        <form method="POST" action="{{ route('seller.support.reply') }}" class="mt-3">
            @csrf
            <input type="hidden" name="message_id" value="2">
            <div class="mb-2">
                <textarea name="reply" class="form-control" rows="3" placeholder="Reply to this message..."></textarea>
            </div>
            <button type="submit" class="btn btn-sm btn-primary">Send Reply</button>
        </form>
    </div>
</div>

<div id="support-unread-tab" style="display:none;">
    <div class="card mb-3 p-3 border-info unread-message" data-message-id="3">
        <div class="d-flex justify-content-between align-items-center">
            <h6>Admin Support (Unread)</h6>
            <small class="text-muted">Today</small>
        </div>
        <p class="mb-0">Please confirm pickup details for order ORD-1030.</p>

        <form method="POST" action="{{ route('seller.support.reply') }}" class="mt-3">
            @csrf
            <input type="hidden" name="message_id" value="3">
            <div class="mb-2">
                <textarea name="reply" class="form-control" rows="3" placeholder="Reply to this message..."></textarea>
            </div>
            <button type="submit" class="btn btn-sm btn-primary">Send Reply</button>
        </form>
    </div>
    <div id="support-unread-empty" class="alert alert-secondary d-none">
        You have no unread support messages.
    </div>
</div>

<script>
    const SUPPORT_READ_KEY = 'seller_support_read_messages';

    function getReadMessages() {
        try {
            return JSON.parse(localStorage.getItem(SUPPORT_READ_KEY) || '[]');
        } catch (e) {
            return [];
        }
    }

    function saveReadMessages(ids) {
        localStorage.setItem(SUPPORT_READ_KEY, JSON.stringify(ids));
    }

    function markMessageRead(messageId) {
        const readMessages = getReadMessages();
        if (!readMessages.includes(messageId)) {
            readMessages.push(messageId);
            saveReadMessages(readMessages);
        }
    }

    function updateUnreadCount() {
        const cards = Array.from(document.querySelectorAll('#support-unread-tab .unread-message'));
        const readMessages = getReadMessages();
        let unreadCount = 0;

        cards.forEach(card => {
            const id = card.dataset.messageId;
            if (readMessages.includes(id)) {
                card.style.display = 'none';
            } else {
                card.style.display = 'block';
                unreadCount += 1;
            }
        });

        const badge = document.getElementById('unread-count');
        const emptyMessage = document.getElementById('support-unread-empty');

        if (badge) {
            badge.textContent = unreadCount;
            badge.style.display = unreadCount > 0 ? 'inline-block' : 'none';
        }

        if (emptyMessage) {
            emptyMessage.classList.toggle('d-none', unreadCount > 0);
        }
    }

    function toggleSupportTab(tab) {
        document.getElementById('support-all-tab').style.display = tab === 'all' ? 'block' : 'none';
        document.getElementById('support-unread-tab').style.display = tab === 'unread' ? 'block' : 'none';

        document.getElementById('support-all').classList.toggle('active', tab === 'all');
        document.getElementById('support-unread').classList.toggle('active', tab === 'unread');

        if (tab === 'unread') {
            document.querySelectorAll('#support-unread-tab .unread-message').forEach(card => {
                if (card.dataset.messageId) {
                    markMessageRead(card.dataset.messageId);
                }
            });
            updateUnreadCount();
        }
    }

    updateUnreadCount();
</script>
@endsection