<!-- Rova AI Assistant Toggle Button -->
<button type="button" id="rova-ai-toggle" onclick="toggleRovaChat()" aria-label="Open Rova AI Assistant" aria-expanded="false" aria-controls="rova-ai-panel" class="fixed bottom-24 right-5 z-40 h-12 px-4 rounded-full bg-light-primary text-light-on-primary shadow-lg hover:bg-light-primary-container hover:scale-105 transition-all duration-200 flex items-center gap-2 font-label text-label-md">
  <span class="material-symbols-outlined text-title-md" aria-hidden="true">smart_toy</span>
  <span>Ask Rova AI</span>
</button>

<!-- Rova AI Assistant Chat Panel -->
<section id="rova-ai-panel" hidden aria-label="Rova AI Website Assistant" class="fixed bottom-24 right-5 z-50 w-[calc(100vw-2.5rem)] sm:w-96 max-h-[75vh] rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-2xl flex flex-col overflow-hidden">
  <div class="px-4 py-3 bg-light-primary text-light-on-primary flex items-center justify-between gap-2">
    <div class="flex items-center gap-2.5">
      <span class="w-8 h-8 rounded-md bg-light-on-primary/15 flex items-center justify-center">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">smart_toy</span>
      </span>
      <div>
        <h3 class="font-headline text-title-md leading-tight">Rova AI Assistant</h3>
        <p class="font-mono text-[11px] opacity-85">Instant answers on pricing, tracks &amp; slots</p>
      </div>
    </div>
    <button type="button" onclick="toggleRovaChat(false)" aria-label="Close AI chat" class="w-8 h-8 rounded-md hover:bg-light-on-primary/15 flex items-center justify-center">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
    </button>
  </div>

  <!-- Quick Topic Chips -->
  <div class="px-3 py-2 bg-light-surface-container-low border-b border-light-outline-variant flex items-center gap-1.5 overflow-x-auto shrink-0">
    <button type="button" onclick="sendRovaQuick('What is the pricing and 40% discount?')" class="shrink-0 px-2.5 py-1 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-xs font-bold text-light-on-surface hover:border-light-primary">Pricing</button>
    <button type="button" onclick="sendRovaQuick('How does the 3-Track Engine work?')" class="shrink-0 px-2.5 py-1 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-xs font-bold text-light-on-surface hover:border-light-primary">3-Track Engine</button>
    <button type="button" onclick="sendRovaQuick('What appointment slots are available?')" class="shrink-0 px-2.5 py-1 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-xs font-bold text-light-on-surface hover:border-light-primary">Available Slots</button>
    <button type="button" onclick="sendRovaQuick('Tell me about client case studies')" class="shrink-0 px-2.5 py-1 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-xs font-bold text-light-on-surface hover:border-light-primary">Case Studies</button>
    <button type="button" onclick="sendRovaQuick('What are the contact details?')" class="shrink-0 px-2.5 py-1 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-xs font-bold text-light-on-surface hover:border-light-primary">Contact</button>
  </div>

  <!-- Messages -->
  <div id="rova-ai-messages" class="flex-1 overflow-y-auto p-3.5 flex flex-col gap-3 bg-light-surface">
    <div class="max-w-[88%] p-3 rounded-lg bg-light-surface-container-low border border-light-outline-variant text-sm text-light-on-surface">
      Hi! I'm <strong>Rova AI</strong>. Ask me anything about Rova's 5M+ B2B data, 3-Track Engine, pricing (40% New Year Offer), case studies, or live strategy call slots.
    </div>
  </div>

  <!-- Input -->
  <form onsubmit="submitRovaChat(event)" class="p-3 bg-light-surface-container-lowest border-t border-light-outline-variant flex items-center gap-2 shrink-0">
    <input id="rova-ai-input" type="text" required maxlength="500" placeholder="Ask about pricing, tracks, slots..." class="flex-1 px-3 py-2 rounded-md bg-light-surface-container-low border border-light-outline-variant text-sm text-light-on-surface focus:border-light-primary focus:ring-0">
    <button id="rova-ai-send" type="submit" aria-label="Send message" class="w-10 h-10 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center hover:bg-light-primary-container transition-colors shrink-0">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
    </button>
  </form>
</section>
