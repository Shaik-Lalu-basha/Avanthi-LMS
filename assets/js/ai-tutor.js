(function () {
  const app = document.getElementById('aiApp');
  if (!app) return;
  const messages = document.getElementById('messages');
  const input = document.getElementById('messageInput');
  const form = document.getElementById('chatForm');
  const sendButton = document.getElementById('sendButton');
  let conversationId = Number(app.dataset.conversationId || 0);

  function escapeHtml(value) {
    return value.replace(/[&<>'"]/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;' }[character]));
  }

  function addMessage(role, content) {
    const wrapper = document.createElement('div');
    wrapper.className = 'ai-message' + (role === 'user' ? ' user' : '');
    wrapper.innerHTML = '<div class="ai-avatar"><i class="fa-solid fa-' + (role === 'user' ? 'user' : 'robot') + '"></i></div><div class="ai-bubble"></div>';
    wrapper.querySelector('.ai-bubble').innerHTML = escapeHtml(content);
    messages.appendChild(wrapper);
    messages.scrollTop = messages.scrollHeight;
  }

  document.querySelectorAll('.ai-suggestion').forEach(button => button.addEventListener('click', () => { input.value = button.textContent; input.focus(); }));
  document.getElementById('newChat').addEventListener('click', () => { window.location.href = 'ai_tutor.php'; });
  input.addEventListener('keydown', event => { if (event.key === 'Enter' && !event.shiftKey) { event.preventDefault(); form.requestSubmit(); } });

  form.addEventListener('submit', async event => {
    event.preventDefault();
    const question = input.value.trim();
    if (!question || sendButton.disabled) return;
    const emptyState = document.getElementById('emptyState');
    if (emptyState) emptyState.remove();
    addMessage('user', question);
    input.value = '';
    sendButton.disabled = true;
    sendButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Thinking';
    try {
      const response = await fetch(app.dataset.endpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ csrf_token: app.dataset.csrf, conversation_id: conversationId, message: question }) });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'The AI request failed.');
      conversationId = Number(result.conversation_id);
      addMessage('assistant', result.answer);
      if (!window.location.search && result.conversation_id) window.history.replaceState({}, '', 'ai_tutor.php?conversation_id=' + result.conversation_id);
    } catch (error) {
      addMessage('assistant', 'I could not answer right now. ' + error.message);
    } finally {
      sendButton.disabled = false;
      sendButton.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send';
      input.focus();
    }
  });
})();