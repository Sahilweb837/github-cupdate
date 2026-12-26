import { gsap } from 'gsap';

document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

    // 0. GSAP Hero Tinder Couple Card Stack + Background Multi-Couple Slider
    const tinderDeck = document.querySelector('[data-tinder-deck]');
    const bgSlider = document.querySelector('[data-hero-bg-slider]');
    const prefersReducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

    if (tinderDeck) {
        const cardContainer = tinderDeck.querySelector('.tinder-deck-cards');
        const cards = Array.from(tinderDeck.querySelectorAll('[data-tinder-card]'));
        const bgSlides = bgSlider ? Array.from(bgSlider.querySelectorAll('[data-bg-index]')) : [];
        const counterEl = tinderDeck.querySelector('[data-deck-current]');
        const prevBtn = tinderDeck.querySelector('[data-deck-prev]');
        const nextBtn = tinderDeck.querySelector('[data-deck-next]');

        let order = cards.map((_, i) => i);
        let isAnimating = false;
        let autoTimer = null;

        if (!prefersReducedMotion) {
            gsap.from('.hero-copy > *', {
                y: 12,
                opacity: 0,
                duration: 0.45,
                stagger: 0.06,
                ease: 'power2.out',
                clearProps: 'transform,opacity',
            });
        }

        const syncBgSlide = (activeIdx) => {
            if (!bgSlides.length) return;
            bgSlides.forEach((slide, i) => {
                const isTarget = i === activeIdx;
                slide.classList.toggle('is-active', isTarget);
                if (prefersReducedMotion) {
                    slide.style.opacity = isTarget ? '1' : '0';
                    return;
                }
                const img = slide.querySelector('img');
                gsap.to(slide, {
                    opacity: isTarget ? 1 : 0,
                    duration: 0.85,
                    ease: 'power2.inOut',
                });
                if (isTarget && img) {
                    gsap.fromTo(
                        img,
                        { scale: 1.05 },
                        { scale: 1, duration: 5.2, ease: 'power1.out', overwrite: 'auto' }
                    );
                }
            });
            if (counterEl) {
                counterEl.textContent = String(activeIdx + 1);
            }
        };

        const layoutDeck = (immediate = false) => {
            const total = order.length;
            order.forEach((cardIdx, stackPos) => {
                const el = cards[cardIdx];
                if (!el) return;
                const depth = Math.min(stackPos, 3);
                const xOffset = stackPos === 0 ? 0 : (stackPos % 2 === 1 ? 10 * depth : -8 * depth);
                const yOffset = depth * 11;
                const scale = 1 - depth * 0.045;
                const rot = stackPos === 0 ? 0 : (stackPos % 2 === 1 ? 2.2 * depth : -2.2 * depth);
                const opacity = stackPos > 3 ? 0 : 1 - depth * 0.1;

                el.style.zIndex = String(total - stackPos);
                el.style.pointerEvents = stackPos === 0 ? 'auto' : 'none';

                const likeStamp = el.querySelector('.tinder-stamp-like');
                const passStamp = el.querySelector('.tinder-stamp-pass');
                if (likeStamp) likeStamp.style.opacity = '0';
                if (passStamp) passStamp.style.opacity = '0';

                if (immediate || prefersReducedMotion) {
                    gsap.set(el, { x: xOffset, y: yOffset, scale, rotation: rot, opacity });
                } else {
                    gsap.to(el, {
                        x: xOffset,
                        y: yOffset,
                        scale,
                        rotation: rot,
                        opacity,
                        duration: 0.42,
                        ease: 'power3.out',
                        overwrite: 'auto',
                    });
                }
            });
            syncBgSlide(order[0]);
        };

        const cycleCard = (direction = 1) => {
            if (isAnimating || order.length < 2) return;
            isAnimating = true;
            const topCard = cards[order[0]];

            const onThrown = () => {
                if (direction > 0) {
                    order.push(order.shift());
                } else {
                    order.unshift(order.pop());
                }
                layoutDeck(false);
                isAnimating = false;
            };

            if (prefersReducedMotion) {
                onThrown();
                return;
            }

            const targetX = direction > 0 ? 340 : -340;
            const targetRot = direction > 0 ? 15 : -15;
            const activeStamp = topCard.querySelector(direction > 0 ? '.tinder-stamp-like' : '.tinder-stamp-pass');
            if (activeStamp) activeStamp.style.opacity = '1';

            gsap.to(topCard, {
                x: targetX,
                y: 16,
                rotation: targetRot,
                opacity: 0,
                duration: 0.36,
                ease: 'power2.in',
                onComplete: () => {
                    gsap.set(topCard, { x: 0, y: 28, rotation: 0, scale: 0.88, opacity: 0 });
                    onThrown();
                },
            });
        };

        const startAuto = () => {
            clearInterval(autoTimer);
            autoTimer = setInterval(() => cycleCard(1), 4600);
        };

        const stopAuto = () => clearInterval(autoTimer);

        // Pointer drag swipe like Tinder
        let dragging = false;
        let startX = 0;
        let currentDx = 0;
        let activeTop = null;

        cardContainer?.addEventListener('pointerdown', (e) => {
            if (isAnimating) return;
            const top = cards[order[0]];
            if (!top || e.target.closest('button')) return;
            dragging = true;
            activeTop = top;
            startX = e.clientX;
            currentDx = 0;
            stopAuto();
            top.setPointerCapture?.(e.pointerId);
        });

        cardContainer?.addEventListener('pointermove', (e) => {
            if (!dragging || !activeTop) return;
            currentDx = e.clientX - startX;
            const rot = Math.max(-14, Math.min(14, currentDx * 0.06));
            gsap.set(activeTop, { x: currentDx, rotation: rot });

            const likeStamp = activeTop.querySelector('.tinder-stamp-like');
            const passStamp = activeTop.querySelector('.tinder-stamp-pass');
            const ratio = Math.min(1, Math.abs(currentDx) / 90);
            if (likeStamp) likeStamp.style.opacity = currentDx > 12 ? String(ratio) : '0';
            if (passStamp) passStamp.style.opacity = currentDx < -12 ? String(ratio) : '0';
        });

        const endDrag = () => {
            if (!dragging || !activeTop) return;
            const dx = currentDx;
            const card = activeTop;
            dragging = false;
            activeTop = null;
            currentDx = 0;

            if (Math.abs(dx) >= 85) {
                cycleCard(dx > 0 ? 1 : -1);
            } else {
                const likeStamp = card.querySelector('.tinder-stamp-like');
                const passStamp = card.querySelector('.tinder-stamp-pass');
                if (likeStamp) likeStamp.style.opacity = '0';
                if (passStamp) passStamp.style.opacity = '0';
                gsap.to(card, { x: 0, rotation: 0, duration: 0.35, ease: 'power3.out' });
            }
            startAuto();
        };

        cardContainer?.addEventListener('pointerup', endDrag);
        cardContainer?.addEventListener('pointercancel', endDrag);

        nextBtn?.addEventListener('click', () => {
            stopAuto();
            cycleCard(1);
            startAuto();
        });
        prevBtn?.addEventListener('click', () => {
            stopAuto();
            cycleCard(-1);
            startAuto();
        });

        tinderDeck.addEventListener('mouseenter', stopAuto);
        tinderDeck.addEventListener('mouseleave', startAuto);

        layoutDeck(true);
        startAuto();
    }

    // 1. Fast navigation progress indicator
    const progressBar = document.getElementById('cupPageProgress');
    document.querySelectorAll('a[href]').forEach((link) => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href') || '';
            if (href.startsWith('#') || link.target === '_blank' || e.metaKey || e.ctrlKey) return;
            if (progressBar) progressBar.classList.add('is-active');
        });
    });

    // 2. Fast skeleton loader reveal + per-image fade-in
    document.querySelectorAll('[data-skeleton-container]').forEach((wrap) => {
        const loader = wrap.querySelector('[data-skeleton-loader]');
        if (!loader) return;
        requestAnimationFrame(() => {
            setTimeout(() => loader.classList.add('is-hidden'), 180);
        });
    });

    // Interactive Chemistry & Conversation Pace Dial on Homepage
    const chemBox = document.querySelector('[data-chemistry-explorer]');
    if (chemBox) {
        const paceRange = document.getElementById('chemPaceRange');
        const settingRange = document.getElementById('chemSettingRange');
        const paceLabel = document.getElementById('chemPaceLabel');
        const settingLabel = document.getElementById('chemSettingLabel');
        const titleEl = document.getElementById('chemResultTitle');
        const descEl = document.getElementById('chemResultDesc');

        const paces = { '1': 'Slow & Literary', '2': 'Thoughtful & Warm', '3': 'Lively & Spontaneous' };
        const settings = { '1': 'Bookstore Corner Table', '2': 'Neighborhood Coffeehouse', '3': 'Garden Terrace & Walk' };
        const presets = {
            '1-1': ['Quiet Bookstore Espresso & Deep Conversation', 'Start with calm messages and meet over filter coffee beside bookshelves.'],
            '1-2': ['Unhurried Afternoon Latte & Safe Video Intro', 'Get comfortable on encrypted 1-to-1 chat before a relaxed café meetup.'],
            '1-3': ['Sunday Park Stroll & Pour-Over Coffee', 'Take time getting to know shared values before a calm garden walk.'],
            '2-1': ['Bookshop Bakery & Story Swap', 'Bring your favorite travel read or Truth or Dare question over warm coffee.'],
            '2-2': ['Relaxed Afternoon Cappuccino & Real Banter', 'Take a 5-minute CupTV video hello first, then meet during daylight at a neighborhood coffee shop.'],
            '2-3': ['Sunlit Patio Iced Coffee & Local Gallery Walk', 'Verify vibes quickly on live chat, then meet in a bright public courtyard.'],
            '3-1': ['Acoustic Café & Truth-or-Dare Icebreakers', 'Play two quick cards on CupDate first and carry that warmth into your meetup.'],
            '3-2': ['Evening Espresso Bar & Road-Trip Planning', 'Fast live CupTV intro followed by planning your next weekend mountain or city meetup.'],
            '3-3': ['Botanical Walk, Cold Brew & Group Travel Crew', 'Join a curated travel group or plan a spontaneous sunny café walk.'],
        };

        const syncChem = () => {
            const p = String(paceRange?.value || '2');
            const s = String(settingRange?.value || '2');
            if (paceLabel) paceLabel.textContent = paces[p] || paces['2'];
            if (settingLabel) settingLabel.textContent = settings[s] || settings['2'];
            const [t, d] = presets[`${p}-${s}`] || presets['2-2'];
            if (titleEl) titleEl.textContent = t;
            if (descEl) descEl.textContent = d;
        };

        paceRange?.addEventListener('input', syncChem);
        settingRange?.addEventListener('input', syncChem);
        syncChem();
    }

    // Interactive 4-Player Truth or Dare Wheel, Custom Prompt & Card Game
    const tdApp = document.querySelector('[data-truth-dare-app]');
    if (tdApp) {
        const tdDeck = [
            { type: 'TRUTH', cat: 'coffee', text: 'What is one green flag you notice within the first five minutes of a coffee date?' },
            { type: 'TRUTH', cat: 'coffee', text: 'Which cafe in your city has the best atmosphere for a calm first conversation?' },
            { type: 'TRUTH', cat: 'couple', text: 'What small daily habit makes you feel most appreciated by a partner?' },
            { type: 'TRUTH', cat: 'couple', text: 'Would you prefer a sunrise mountain road trip or a rainy bookstore afternoon together?' },
            { type: 'TRUTH', cat: 'friends', text: 'What trip across India surprised you the most and why?' },
            { type: 'TRUTH', cat: 'friends', text: 'If your group had 48 hours and a full fuel tank this weekend, where would you drive?' },
            { type: 'TRUTH', cat: 'video', text: 'What song or playlist always improves your mood during a busy week?' },
            { type: 'TRUTH', cat: 'video', text: 'What hobby are you genuinely curious to learn this year?' },
            { type: 'DARE', cat: 'coffee', text: 'Order or recommend the next drink or pastry for someone in the group based on their style.' },
            { type: 'DARE', cat: 'coffee', text: 'Share the most candid photo from your last coffee walk or mountain viewpoint.' },
            { type: 'DARE', cat: 'couple', text: 'Give two sincere, specific compliments about how the chosen person handles conversations.' },
            { type: 'DARE', cat: 'couple', text: 'Plan an imaginary Sunday morning itinerary in under 30 seconds.' },
            { type: 'DARE', cat: 'friends', text: 'Describe your dream weekend travel route using only three city names and one food dish.' },
            { type: 'DARE', cat: 'friends', text: 'Share the funniest minor travel detour that turned into a great memory.' },
            { type: 'DARE', cat: 'video', text: 'Show the mug, notebook, or view beside you right now on camera and tell its short story.' },
            { type: 'DARE', cat: 'video', text: 'Ask one unexpected icebreaker question before the timer hits 60 seconds.' },
        ];

        let activeCat = 'all';
        let selectedPlayer = '';
        let wheelDeg = 0;
        let isSpinning = false;

        const cardEl = document.getElementById('tdPromptCard');
        const modeEl = document.getElementById('tdModeLabel');
        const chosenEl = document.getElementById('tdChosenPlayer');
        const textEl = document.getElementById('tdPromptText');
        const hintEl = document.getElementById('tdCategoryHint');
        const copyBtn = document.getElementById('tdCopyBtn');

        const wheelSvg = document.getElementById('tdWheelSvg');
        const wheelRotator = document.getElementById('tdWheelRotator');
        const playersWrap = document.getElementById('tdPlayersInputs');
        const turnIndicator = document.getElementById('tdTurnIndicator');
        const spinBtn = document.getElementById('tdSpinWheelBtn');
        const addPlayerBtn = document.getElementById('tdAddPlayerBtn');
        const resetPlayersBtn = document.getElementById('tdResetPlayersBtn');
        const customForm = document.getElementById('tdCustomForm');
        const customType = document.getElementById('tdCustomType');
        const customInput = document.getElementById('tdCustomInput');

        const sliceColors = ['#6B162E', '#242327', '#8C2542', '#49474E', '#4A0D1E', '#3A383E', '#781D3A', '#625F66'];

        const getPlayers = () => {
            if (!playersWrap) return ['Aarav', 'Meera', 'Kabir', 'Diya'];
            const vals = Array.from(playersWrap.querySelectorAll('.td-player-input'))
                .map((inp, idx) => inp.value.trim() || `Friend ${idx + 1}`)
                .filter(Boolean);
            return vals.length >= 2 ? vals : ['Player 1', 'Player 2'];
        };

        const renderWheel = () => {
            if (!wheelSvg) return;
            const players = getPlayers();
            const count = players.length;
            const cx = 160;
            const cy = 160;
            const r = 148;
            const step = (Math.PI * 2) / count;
            wheelSvg.innerHTML = '';

            players.forEach((name, idx) => {
                const startAngle = -Math.PI / 2 - step / 2 + idx * step;
                const endAngle = startAngle + step;
                const x1 = cx + r * Math.cos(startAngle);
                const y1 = cy + r * Math.sin(startAngle);
                const x2 = cx + r * Math.cos(endAngle);
                const y2 = cy + r * Math.sin(endAngle);
                const largeArc = step > Math.PI ? 1 : 0;

                const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                path.setAttribute('d', `M ${cx} ${cy} L ${x1.toFixed(2)} ${y1.toFixed(2)} A ${r} ${r} 0 ${largeArc} 1 ${x2.toFixed(2)} ${y2.toFixed(2)} Z`);
                path.setAttribute('fill', sliceColors[idx % sliceColors.length]);
                path.setAttribute('stroke', '#FFFFFF');
                path.setAttribute('stroke-width', '2.5');
                wheelSvg.appendChild(path);

                const midDeg = idx * (360 / count);
                const text = document.createElementNS('http://www.w3.org/2000/svg', 'text');
                text.setAttribute('x', String(cx));
                text.setAttribute('y', String(cy - r * 0.62));
                text.setAttribute('fill', '#FFFFFF');
                text.setAttribute('font-size', count > 5 ? '11' : '13');
                text.setAttribute('font-weight', '700');
                text.setAttribute('text-anchor', 'middle');
                text.setAttribute('dominant-baseline', 'middle');
                text.setAttribute('transform', `rotate(${midDeg.toFixed(1)} ${cx} ${cy})`);
                text.textContent = name.slice(0, 12);
                wheelSvg.appendChild(text);
            });

            const hub = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            hub.setAttribute('cx', String(cx));
            hub.setAttribute('cy', String(cy));
            hub.setAttribute('r', '22');
            hub.setAttribute('fill', '#F4F3F1');
            hub.setAttribute('stroke', '#242327');
            hub.setAttribute('stroke-width', '3');
            wheelSvg.appendChild(hub);
        };

        playersWrap?.addEventListener('input', renderWheel);
        renderWheel();

        addPlayerBtn?.addEventListener('click', () => {
            if (!playersWrap) return;
            const current = playersWrap.querySelectorAll('.td-player-input').length;
            if (current >= 8) return;
            const row = document.createElement('div');
            row.className = 'td-player-row';
            const inp = document.createElement('input');
            inp.type = 'text';
            inp.className = 'td-player-input';
            inp.maxLength = 20;
            inp.placeholder = `Friend ${current + 1}`;
            inp.value = `Friend ${current + 1}`;
            inp.setAttribute('aria-label', `Player ${current + 1} name`);
            row.appendChild(inp);
            playersWrap.appendChild(row);
            renderWheel();
        });

        resetPlayersBtn?.addEventListener('click', () => {
            if (!playersWrap) return;
            playersWrap.innerHTML = '';
            ['Aarav', 'Meera', 'Kabir', 'Diya'].forEach((def, idx) => {
                const row = document.createElement('div');
                row.className = 'td-player-row';
                const inp = document.createElement('input');
                inp.type = 'text';
                inp.className = 'td-player-input';
                inp.maxLength = 20;
                inp.value = def;
                inp.setAttribute('aria-label', `Player ${idx + 1} name`);
                row.appendChild(inp);
                playersWrap.appendChild(row);
            });
            selectedPlayer = '';
            if (chosenEl) chosenEl.textContent = 'Spin the wheel to pick a player, or draw anytime';
            if (turnIndicator) turnIndicator.textContent = 'Ready to spin';
            renderWheel();
        });

        spinBtn?.addEventListener('click', () => {
            if (isSpinning || !wheelRotator) return;
            const players = getPlayers();
            const count = players.length;
            const pickedIdx = Math.floor(Math.random() * count);
            const sliceAngle = 360 / count;
            const neededRemainder = (360 - ((pickedIdx * sliceAngle) % 360)) % 360;
            const currentRem = ((wheelDeg % 360) + 360) % 360;
            const delta = (neededRemainder - currentRem + 360) % 360;
            wheelDeg += 1440 + delta;

            isSpinning = true;
            spinBtn.disabled = true;
            if (turnIndicator) turnIndicator.textContent = 'Spinning wheel...';

            if (prefersReducedMotion) {
                wheelRotator.style.transition = 'none';
            } else {
                wheelRotator.style.transition = 'transform 3.2s cubic-bezier(0.18, 0.88, 0.22, 1)';
            }
            wheelRotator.style.transform = `rotate(${wheelDeg}deg)`;

            setTimeout(() => {
                isSpinning = false;
                spinBtn.disabled = false;
                selectedPlayer = players[pickedIdx];
                if (turnIndicator) turnIndicator.textContent = `Turn: ${selectedPlayer}`;
                if (chosenEl) chosenEl.textContent = `Chosen Friend: ${selectedPlayer}`;
                if (textEl) textEl.textContent = `${selectedPlayer} is up! Tap Draw Truth, Draw Dare, or type a custom prompt below.`;
                if (hintEl) hintEl.textContent = `Active group: ${players.join(', ')}`;
            }, prefersReducedMotion ? 50 : 3250);
        });

        tdApp.querySelectorAll('[data-td-category]').forEach((btn) => {
            btn.addEventListener('click', () => {
                tdApp.querySelectorAll('[data-td-category]').forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                activeCat = btn.getAttribute('data-td-category') || 'all';
            });
        });

        const revealCard = (typeLabel, promptBody, hintText) => {
            if (modeEl) modeEl.textContent = typeLabel;
            if (chosenEl && selectedPlayer) chosenEl.textContent = `Turn: ${selectedPlayer}`;
            if (textEl) textEl.textContent = promptBody;
            if (hintEl) hintEl.textContent = hintText;
            if (!prefersReducedMotion && cardEl?.animate) {
                cardEl.animate(
                    [
                        { transform: 'scale(0.96) translateY(8px)', opacity: 0.65 },
                        { transform: 'scale(1) translateY(0)', opacity: 1 },
                    ],
                    { duration: 280, easing: 'ease-out' }
                );
            }
        };

        const drawCard = (wantedType = null) => {
            const pool = tdDeck.filter((item) => {
                const catOk = activeCat === 'all' || item.cat === activeCat;
                const typeOk = !wantedType || item.type === wantedType;
                return catOk && typeOk;
            });
            const pick = pool[Math.floor(Math.random() * pool.length)] || tdDeck[0];
            const prefix = selectedPlayer ? `${selectedPlayer}: ` : '';
            revealCard(pick.type, `${prefix}${pick.text}`, `Category: ${pick.cat.toUpperCase()} · Respectful CupDate Deck`);
        };

        document.getElementById('tdTruthBtn')?.addEventListener('click', () => drawCard('TRUTH'));
        document.getElementById('tdDareBtn')?.addEventListener('click', () => drawCard('DARE'));
        document.getElementById('tdRandomBtn')?.addEventListener('click', () => drawCard(null));

        customForm?.addEventListener('submit', (e) => {
            e.preventDefault();
            const qText = (customInput?.value || '').trim();
            if (!qText) return;
            const kind = customType?.value || 'TRUTH';
            const prefix = selectedPlayer ? `${selectedPlayer}: ` : '';
            revealCard(`CUSTOM ${kind}`, `${prefix}${qText}`, 'Asked directly by your group');
            if (customInput) customInput.value = '';
        });

        copyBtn?.addEventListener('click', async () => {
            const content = `${modeEl?.textContent}: ${textEl?.textContent}`;
            try {
                await navigator.clipboard.writeText(content);
                copyBtn.textContent = 'Copied';
                setTimeout(() => { copyBtn.textContent = 'Copy Prompt'; }, 1600);
            } catch {
                copyBtn.textContent = 'Copy Prompt';
            }
        });
    }

    document.querySelectorAll('.profile-card-img-wrap img, .moment-img-wrap img').forEach((img) => {
        if (img.complete) {
            img.classList.add('is-loaded');
        } else {
            img.addEventListener('load', () => img.classList.add('is-loaded'), { once: true });
            img.addEventListener('error', () => img.classList.add('is-loaded'), { once: true });
        }
    });

    // Mobile messages back-to-threads toggle
    const msgShell = document.getElementById('messagesShell');
    const backToThreads = document.getElementById('mobileBackToThreads');
    if (msgShell && backToThreads) {
        backToThreads.addEventListener('click', () => {
            msgShell.classList.remove('has-active-chat');
        });
    }

    // 3. Mobile menu toggle
    const navToggle = document.getElementById('navToggle');
    const siteNav = document.getElementById('siteNav');
    if (navToggle && siteNav) {
        navToggle.addEventListener('click', () => {
            const open = siteNav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', String(open));
        });
    }

    // 4. FAQ accordion
    document.querySelectorAll('[data-faq-accordion] .faq-question').forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.faq-item');
            const open = item.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', String(open));
        });
    });

    // 5. Discover AJAX Like / Pass / Send Request persisted safely
    document.querySelectorAll('[data-swipe-btn]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const targetId = btn.getAttribute('data-target');
            const action = btn.getAttribute('data-action');
            const card = btn.closest('[data-discover-card]');
            btn.disabled = true;

            try {
                const res = await fetch('/app/swipe', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({ target_id: Number(targetId), action }),
                });
                const data = await res.json();
                if (res.ok && data.ok) {
                    btn.textContent = action === 'dislike' ? 'Passed' : (data.matched ? 'Matched' : 'Requested');
                    if (card && action === 'dislike') card.style.opacity = '0.55';
                } else {
                    btn.disabled = false;
                }
            } catch {
                btn.disabled = false;
            }
        });
    });

    // 6. Real-time 1-to-1 Chat Polling + AJAX Send
    const chatFeed = document.getElementById('liveChatFeed');
    const chatForm = document.getElementById('liveChatForm');
    if (chatFeed && chatForm) {
        chatFeed.scrollTop = chatFeed.scrollHeight;
        let lastId = Number(chatFeed.getAttribute('data-last-id') || 0);
        const pollUrl = chatFeed.getAttribute('data-poll-url');
        const seenMsgIds = new Set(
            Array.from(chatFeed.querySelectorAll('[data-msg-id]')).map((el) => Number(el.getAttribute('data-msg-id')))
        );

        const appendMessage = (m) => {
            const msgId = Number(m.id || 0);
            if (msgId > 0 && seenMsgIds.has(msgId)) return;
            if (msgId > 0) seenMsgIds.add(msgId);

            document.getElementById('chatEmptyNote')?.remove();
            const wrap = document.createElement('div');
            wrap.className = `chat-msg ${m.is_me ? 'is-me' : 'is-them'}`;
            if (msgId > 0) wrap.setAttribute('data-msg-id', String(msgId));
            const bubble = document.createElement('div');
            bubble.className = 'chat-msg-bubble';
            if (m.image_url) {
                const img = document.createElement('img');
                img.src = m.image_url;
                img.className = 'chat-shared-img js-chat-zoom';
                img.alt = 'Shared photo';
                bubble.appendChild(img);
            }
            if (m.body) {
                const p = document.createElement('p');
                p.textContent = m.body;
                bubble.appendChild(p);
            }
            const time = document.createElement('span');
            time.className = 'chat-msg-time';
            time.textContent = `${m.time || 'Just now'}${m.is_me ? ' · Sent' : ''}`;
            wrap.append(bubble, time);
            chatFeed.appendChild(wrap);
            chatFeed.scrollTop = chatFeed.scrollHeight;
        };

        const chatImageInput = document.getElementById('chatImageInput');
        const previewBar = document.getElementById('chatImagePreviewBar');
        const previewImg = document.getElementById('chatImagePreviewEl');
        const previewName = document.getElementById('chatImageFileName');
        const clearImgBtn = document.getElementById('clearChatImageBtn');
        const errBanner = document.getElementById('chatErrorBanner');
        const sendBtn = document.getElementById('chatSendBtn');
        const chatInput = document.getElementById('chatTextInput');

        chatInput?.addEventListener('focus', () => {
            setTimeout(() => { chatFeed.scrollTop = chatFeed.scrollHeight; }, 160);
        });

        const showChatError = (msg) => {
            if (!errBanner) return;
            errBanner.textContent = msg;
            errBanner.hidden = false;
            setTimeout(() => { errBanner.hidden = true; }, 4500);
        };

        chatImageInput?.addEventListener('change', () => {
            const file = chatImageInput.files?.[0];
            if (!file) {
                if (previewBar) previewBar.hidden = true;
                return;
            }
            if (previewImg) previewImg.src = URL.createObjectURL(file);
            if (previewName) previewName.textContent = file.name;
            if (previewBar) previewBar.hidden = false;
        });

        clearImgBtn?.addEventListener('click', () => {
            if (chatImageInput) chatImageInput.value = '';
            if (previewBar) previewBar.hidden = true;
        });

        const updateActiveThreadPreview = (previewText) => {
            const activeThread = document.querySelector('.thread-item.is-active');
            if (!activeThread) return;
            const previewEl = activeThread.querySelector('.thread-preview');
            if (previewEl && previewText) {
                previewEl.textContent = previewText.length > 34 ? `${previewText.slice(0, 34)}...` : previewText;
            }
            activeThread.querySelector('.unread-badge')?.remove();
        };

        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const text = (chatInput?.value || '').trim();
            const hasFile = chatImageInput && chatImageInput.files.length > 0;
            if (!text && !hasFile) return;

            if (sendBtn) {
                sendBtn.disabled = true;
                sendBtn.textContent = 'Sending...';
            }
            try {
                let res;
                if (hasFile) {
                    const fd = new FormData();
                    if (text) fd.append('message', text);
                    fd.append('image', chatImageInput.files[0]);
                    res = await fetch(chatForm.action, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: fd,
                    });
                } else {
                    res = await fetch(chatForm.action, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({ message: text }),
                    });
                }

                if (res.status === 419) {
                    showChatError('Session expired. Please refresh the page to continue chatting.');
                    return;
                }

                const isJson = (res.headers.get('content-type') || '').includes('application/json');
                const data = isJson ? await res.json() : {};

                if (res.ok && data.ok) {
                    if (chatInput) {
                        chatInput.value = '';
                        chatInput.focus();
                    }
                    if (chatImageInput) chatImageInput.value = '';
                    if (previewBar) previewBar.hidden = true;
                    lastId = Math.max(lastId, Number(data.message.id));
                    chatFeed.setAttribute('data-last-id', String(lastId));
                    appendMessage({ ...data.message, is_me: true });
                    updateActiveThreadPreview(data.message.body || 'Photo');
                } else if (data.error) {
                    showChatError(data.error);
                } else if (data.errors) {
                    const firstErr = Object.values(data.errors).flat()[0];
                    if (firstErr) showChatError(String(firstErr));
                } else {
                    showChatError('Unable to send message right now. Please try again.');
                }
            } catch {
                showChatError('Could not send message. Please check your connection.');
            } finally {
                if (sendBtn) {
                    sendBtn.disabled = false;
                    sendBtn.textContent = 'Send';
                }
            }
        });

        // Photo lightbox for shared images
        const lightbox = document.getElementById('chatPhotoLightbox');
        const lightboxImg = document.getElementById('chatLightboxImg');
        chatFeed.addEventListener('click', (e) => {
            const target = e.target;
            if (target instanceof HTMLImageElement && target.classList.contains('js-chat-zoom') && lightbox && lightboxImg) {
                lightboxImg.src = target.src;
                lightbox.hidden = false;
            }
        });
        document.getElementById('closeChatLightbox')?.addEventListener('click', () => { if (lightbox) lightbox.hidden = true; });
        lightbox?.addEventListener('click', (e) => { if (e.target === lightbox) lightbox.hidden = true; });

        setInterval(async () => {
            if (!pollUrl) return;
            try {
                const res = await fetch(`${pollUrl}?after=${lastId}`, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                const statusEl = document.getElementById('partnerOnlineStatus');
                if (statusEl && data.partner_status) statusEl.textContent = data.partner_status;
                (data.messages || []).forEach((m) => {
                    lastId = Math.max(lastId, Number(m.id));
                    chatFeed.setAttribute('data-last-id', String(lastId));
                    if (!m.is_me) {
                        appendMessage(m);
                        updateActiveThreadPreview(m.body || 'Photo');
                    }
                });
            } catch {
                // ignore network hiccup
            }
        }, 3000);
    }

    // 7. Incoming Call Toast across App Pages
    const incomingToast = document.getElementById('incomingCallToast');
    const incomingUrl = '/app/video-call/incoming';
    if (incomingToast) {
        setInterval(async () => {
            try {
                const res = await fetch(incomingUrl, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                if (data.call) {
                    document.getElementById('incomingCallerName').textContent = `Incoming call from ${data.call.caller?.full_name || 'Member'}`;
                    document.getElementById('incomingJoinLink').href = `/app/video-call?with=${data.call.caller_id}&call=${data.call.id}`;
                    incomingToast.hidden = false;
                } else {
                    incomingToast.hidden = true;
                }
            } catch {
                // silent
            }
        }, 5000);
    }

    // 8. WebRTC 1-on-1 Video Calling
    const videoApp = document.querySelector('[data-webrtc-app]');
    if (videoApp) {
        const startBtn = document.getElementById('startCallBtn');
        const acceptBtn = document.getElementById('acceptCallBtn');
        const muteBtn = document.getElementById('toggleMuteBtn');
        const camBtn = document.getElementById('toggleCamBtn');
        const endBtn = document.getElementById('endCallBtn');
        const partnerSelect = document.getElementById('callPartnerSelect');
        const statusText = document.getElementById('videoStatusText');
        const placeholder = document.getElementById('videoPlaceholder');
        const localVideo = document.getElementById('localVideo');
        const remoteVideo = document.getElementById('remoteVideo');
        const timerEl = document.getElementById('videoCallTimer');

        let localStream = null;
        let pc = null;
        let activeCallId = new URLSearchParams(window.location.search).get('call');
        let lastSignalId = 0;
        let pollTimer = null;
        let clockTimer = null;
        let seconds = 0;

        const startMedia = async () => {
            if (!localStream) {
                localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
                localVideo.srcObject = localStream;
            }
            placeholder.style.display = 'none';
            muteBtn.disabled = false;
            camBtn.disabled = false;
            endBtn.disabled = false;
        };

        const createPeer = (callId) => {
            pc = new RTCPeerConnection({ iceServers: [{ urls: 'stun:stun.l.google.com:19302' }] });
            localStream.getTracks().forEach((track) => pc.addTrack(track, localStream));
            pc.ontrack = (ev) => { remoteVideo.srcObject = ev.streams[0]; };
            pc.onicecandidate = async (ev) => {
                if (ev.candidate) {
                    await fetch(`/app/video-call/${callId}/signal`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: JSON.stringify({ type: 'ice', payload: JSON.stringify(ev.candidate) }),
                    });
                }
            };
        };

        const startTimer = () => {
            seconds = 0;
            clearInterval(clockTimer);
            clockTimer = setInterval(() => {
                seconds += 1;
                const mins = String(Math.floor(seconds / 60)).padStart(2, '0');
                const secs = String(seconds % 60).padStart(2, '0');
                timerEl.textContent = `${mins}:${secs}`;
            }, 1000);
        };

        const beginSignalPolling = (callId) => {
            clearInterval(pollTimer);
            pollTimer = setInterval(async () => {
                const res = await fetch(`/app/video-call/${callId}/signals?after=${lastSignalId}`);
                if (!res.ok) return;
                const data = await res.json();
                for (const sig of data.signals || []) {
                    lastSignalId = Math.max(lastSignalId, sig.id);
                    const payload = JSON.parse(sig.payload);
                    if (sig.type === 'offer') {
                        await pc.setRemoteDescription(new RTCSessionDescription(payload));
                        const answer = await pc.createAnswer();
                        await pc.setLocalDescription(answer);
                        await fetch(`/app/video-call/${callId}/signal`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                            body: JSON.stringify({ type: 'answer', payload: JSON.stringify(answer) }),
                        });
                        startTimer();
                    } else if (sig.type === 'answer') {
                        await pc.setRemoteDescription(new RTCSessionDescription(payload));
                        startTimer();
                    } else if (sig.type === 'ice') {
                        await pc.addIceCandidate(new RTCIceCandidate(payload));
                    }
                }
            }, 2000);
        };

        if (activeCallId) {
            acceptBtn.hidden = false;
            statusText.textContent = 'Incoming video call waiting - click Accept Incoming';
        }

        startBtn?.addEventListener('click', async () => {
            const receiverId = partnerSelect.value;
            if (!receiverId) return alert('Choose a connection first.');
            try {
                await startMedia();
                const res = await fetch(videoApp.dataset.startUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ receiver_id: Number(receiverId) }),
                });
                const data = await res.json();
                activeCallId = data.call.id;
                createPeer(activeCallId);
                const offer = await pc.createOffer();
                await pc.setLocalDescription(offer);
                await fetch(`/app/video-call/${activeCallId}/signal`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ type: 'offer', payload: JSON.stringify(offer) }),
                });
                beginSignalPolling(activeCallId);
                startTimer();
            } catch {
                statusText.textContent = 'Allow camera & microphone permissions to place a video call.';
            }
        });

        acceptBtn?.addEventListener('click', async () => {
            if (!activeCallId) return;
            await startMedia();
            createPeer(activeCallId);
            await fetch(`/app/video-call/${activeCallId}/status`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ status: 'accepted' }),
            });
            acceptBtn.hidden = true;
            beginSignalPolling(activeCallId);
            startTimer();
        });

        muteBtn?.addEventListener('click', () => {
            if (!localStream) return;
            const audioTrack = localStream.getAudioTracks()[0];
            if (audioTrack) {
                audioTrack.enabled = !audioTrack.enabled;
                muteBtn.textContent = audioTrack.enabled ? 'Mute Mic' : 'Unmute Mic';
            }
        });

        camBtn?.addEventListener('click', () => {
            if (!localStream) return;
            const videoTrack = localStream.getVideoTracks()[0];
            if (videoTrack) {
                videoTrack.enabled = !videoTrack.enabled;
                camBtn.textContent = videoTrack.enabled ? 'Camera Off' : 'Camera On';
            }
        });

        endBtn?.addEventListener('click', async () => {
            clearInterval(pollTimer);
            clearInterval(clockTimer);
            localStream?.getTracks().forEach((t) => t.stop());
            pc?.close();
            if (activeCallId) {
                await fetch(`/app/video-call/${activeCallId}/status`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ status: 'ended', duration_seconds: seconds }),
                });
            }
            window.location.href = '/app/video-call';
        });
    }

    // 9. Fast link hover prefetch for instant navigation
    const prefetched = new Set();
    document.querySelectorAll('a[href^="/"]').forEach((a) => {
        a.addEventListener('mouseenter', () => {
            const href = a.getAttribute('href');
            if (!href || prefetched.has(href) || href.startsWith('/logout')) return;
            prefetched.add(href);
            const link = document.createElement('link');
            link.rel = 'prefetch';
            link.href = href;
            document.head.appendChild(link);
        }, { passive: true, once: true });
    });

    // 10. Real-time live visitor & member counts (real counts only)
    const liveStatsUrl = document.body.getAttribute('data-live-stats-url');
    if (liveStatsUrl) {
        const updateLiveStats = async () => {
            try {
                const res = await fetch(liveStatsUrl, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                document.querySelectorAll('[data-live-visitors]').forEach((el) => {
                    el.textContent = String(data.active_visitors ?? 0);
                });
                document.querySelectorAll('[data-live-members]').forEach((el) => {
                    el.textContent = String(data.online_members ?? 0);
                });
                const qEl = document.getElementById('liveQueueCount');
                if (qEl) qEl.textContent = String(data.live_video_active ?? 0);
            } catch {
                // ignore transient network error
            }
        };
        setInterval(updateLiveStats, 15000);
    }

    // 11. Featured Profile Preview Modal
    const modal = document.getElementById('profilePreviewModal');
    if (modal) {
        const closeBtn = document.getElementById('closeProfileModal');
        document.querySelectorAll('.js-open-profile-modal').forEach((btn) => {
            btn.addEventListener('click', () => {
                const card = btn.closest('.js-profile-preview');
                if (!card) return;
                document.getElementById('modalProfileImg').src = card.dataset.avatar || '';
                document.getElementById('modalProfileName').textContent = card.dataset.name || 'Member';
                document.getElementById('modalProfileCity').textContent = card.dataset.city || '';
                document.getElementById('modalProfileBio').textContent = card.dataset.bio || '';
                document.getElementById('modalProfileCoffee').textContent = card.dataset.coffee || 'Cappuccino';
                document.getElementById('modalProfileBadge').textContent = card.dataset.verified || 'Member';
                modal.hidden = false;
            });
        });
        closeBtn?.addEventListener('click', () => { modal.hidden = true; });
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.hidden = true;
        });
    }

    // 12. 100+ Cities SEO Directory Live Search
    const citySearch = document.getElementById('cityDirectorySearch');
    if (citySearch) {
        citySearch.addEventListener('input', () => {
            const q = citySearch.value.trim().toLowerCase();
            document.querySelectorAll('[data-city-group]').forEach((group) => {
                let visible = 0;
                group.querySelectorAll('[data-city-item]').forEach((item) => {
                    const match = !q || (item.dataset.cityItem || '').includes(q);
                    item.style.display = match ? '' : 'none';
                    if (match) visible += 1;
                });
                group.style.display = visible > 0 ? '' : 'none';
            });
        });
    }

    // 13. Messages Thread Filter & Icebreakers
    const threadSearch = document.getElementById('threadsSearchInput');
    if (threadSearch) {
        threadSearch.addEventListener('input', () => {
            const q = threadSearch.value.trim().toLowerCase();
            document.querySelectorAll('[data-thread-name]').forEach((row) => {
                const match = !q || (row.dataset.threadName || '').includes(q);
                row.style.display = match ? '' : 'none';
            });
        });
    }
    document.querySelectorAll('.js-icebreaker').forEach((chip) => {
        chip.addEventListener('click', () => {
            const input = document.getElementById('chatTextInput');
            if (input) {
                input.value = chip.dataset.msg || '';
                input.focus();
            }
        });
    });

    // 14. Coffee Moments Social Media Share & Tracking
    const trackShare = (bar) => {
        const endpoint = bar?.getAttribute('data-share-endpoint');
        if (!endpoint) return;
        fetch(endpoint, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf } }).catch(() => { });
    };
    document.querySelectorAll('.js-share-track').forEach((a) => {
        a.addEventListener('click', () => trackShare(a.closest('[data-share-endpoint]')));
    });
    document.querySelectorAll('.js-native-share').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const title = btn.dataset.title || 'CupDate Moment';
            const text = btn.dataset.text || '';
            const url = btn.dataset.url || window.location.href;
            trackShare(btn.closest('[data-share-endpoint]'));
            if (navigator.share) {
                try {
                    await navigator.share({ title, text, url });
                    return;
                } catch {
                    // fallback to clipboard
                }
            }
            if (navigator.clipboard) {
                await navigator.clipboard.writeText(url);
                const orig = btn.textContent;
                btn.textContent = 'Link Copied';
                setTimeout(() => { btn.textContent = orig; }, 1800);
            }
        });
    });

    // 15. OmeTV-Style Random Live Video Match
    const omeApp = document.getElementById('ometvApp');
    if (omeApp) {
        const startBtn = document.getElementById('omeStartBtn');
        const nextBtn = document.getElementById('omeNextBtn');
        const muteBtn = document.getElementById('omeMuteBtn');
        const camBtn = document.getElementById('omeCamBtn');
        const stopBtn = document.getElementById('omeStopBtn');
        const reportBtn = document.getElementById('omeReportBtn');
        const partnerLabel = document.getElementById('omePartnerLabel');
        const statusSub = document.getElementById('omeStatusSub');
        const partnerBadge = document.getElementById('omePartnerBadge');
        const remoteOverlay = document.getElementById('omeRemoteOverlay');
        const localOverlay = document.getElementById('omeLocalOverlay');
        const localVideo = document.getElementById('omeLocalVideo');
        const remoteVideo = document.getElementById('omeRemoteVideo');
        const omeChatFeed = document.getElementById('omeChatFeed');
        const omeChatForm = document.getElementById('omeChatForm');
        const omeChatInput = document.getElementById('omeChatInput');
        const omeChatSend = document.getElementById('omeChatSend');

        let omeStream = null;
        let omePc = null;
        let queueId = null;
        let roomId = null;
        let lastSignal = 0;
        let lastMsg = 0;
        let pollTimer = null;

        const appendOmeMsg = (sender, text, isMe = false) => {
            if (!omeChatFeed) return;
            const row = document.createElement('div');
            row.className = `ome-chat-line ${isMe ? 'is-me' : ''}`;
            const strong = document.createElement('strong');
            strong.textContent = `${sender}: `;
            const span = document.createElement('span');
            span.textContent = text;
            row.append(strong, span);
            omeChatFeed.appendChild(row);
            omeChatFeed.scrollTop = omeChatFeed.scrollHeight;
        };

        let pendingIce = [];

        const ensureCamera = async () => {
            if (!omeStream) {
                try {
                    omeStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
                } catch {
                    try {
                        omeStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                    } catch {
                        omeStream = await navigator.mediaDevices.getUserMedia({ video: false, audio: true });
                    }
                }
                localVideo.srcObject = omeStream;
                if (localOverlay) localOverlay.style.display = 'none';
            }
            muteBtn.disabled = false;
            camBtn.disabled = false;
            stopBtn.disabled = false;
        };

        const resetPeer = () => {
            if (omePc) {
                omePc.close();
                omePc = null;
            }
            pendingIce = [];
            remoteVideo.srcObject = null;
            if (remoteOverlay) remoteOverlay.style.display = 'flex';
            if (partnerBadge) partnerBadge.hidden = true;
            roomId = null;
            lastSignal = 0;
            lastMsg = 0;
            omeChatInput.disabled = true;
            omeChatSend.disabled = true;
            reportBtn.disabled = true;
        };

        const flushPendingIce = async () => {
            if (!omePc || !omePc.remoteDescription) return;
            while (pendingIce.length > 0) {
                const cand = pendingIce.shift();
                try {
                    await omePc.addIceCandidate(new RTCIceCandidate(cand));
                } catch {
                    // Ignore stale ICE candidates
                }
            }
        };

        const initPeer = async (match) => {
            roomId = match.room_id;
            partnerLabel.textContent = `Connected with ${match.partner_name} (${match.partner_country})`;
            statusSub.textContent = 'Connecting encrypted live video...';
            if (partnerBadge) {
                partnerBadge.textContent = `${match.partner_name} · Live`;
                partnerBadge.hidden = false;
            }
            omeChatFeed.innerHTML = '';
            omeChatInput.disabled = false;
            omeChatSend.disabled = false;
            reportBtn.disabled = false;

            omePc = new RTCPeerConnection({
                iceServers: [
                    { urls: 'stun:stun.l.google.com:19302' },
                    { urls: 'stun:stun1.l.google.com:19302' },
                    { urls: 'stun:stun2.l.google.com:19302' },
                ],
            });
            omeStream.getTracks().forEach((t) => omePc.addTrack(t, omeStream));
            omePc.ontrack = (ev) => {
                remoteVideo.srcObject = ev.streams[0] || new MediaStream([ev.track]);
                if (remoteOverlay) remoteOverlay.style.display = 'none';
                statusSub.textContent = 'Encrypted live video active - stay respectful';
            };
            omePc.onconnectionstatechange = () => {
                if (!omePc) return;
                if (omePc.connectionState === 'connected') {
                    statusSub.textContent = 'Encrypted live video active - stay respectful';
                } else if (omePc.connectionState === 'failed') {
                    statusSub.textContent = 'Connection dropped - tap Next Match to reconnect';
                }
            };
            omePc.onicecandidate = async (ev) => {
                if (ev.candidate && queueId) {
                    await fetch(omeApp.dataset.signalUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: JSON.stringify({ queue_id: queueId, type: 'ice', payload: JSON.stringify(ev.candidate) }),
                    });
                }
            };

            if (match.initiator) {
                const offer = await omePc.createOffer();
                await omePc.setLocalDescription(offer);
                await fetch(omeApp.dataset.signalUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ queue_id: queueId, type: 'offer', payload: JSON.stringify(offer) }),
                });
            }
        };

        let joinSeq = 0;
        let isJoining = false;

        const joinQueue = async () => {
            if (isJoining) return;
            isJoining = true;
            const mySeq = ++joinSeq;

            clearInterval(pollTimer);
            pollTimer = null;
            resetPeer();
            queueId = null;

            partnerLabel.textContent = 'Finding an online match...';
            statusSub.textContent = 'Matching you with a safe, verified peer';
            nextBtn.disabled = true;

            try {
                await ensureCamera();

                const res = await fetch(omeApp.dataset.joinUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({
                        target_gender: document.getElementById('omeTargetGender')?.value || 'everyone',
                        country: document.getElementById('omeCountry')?.value || 'all',
                    }),
                });

                if (mySeq !== joinSeq) return;

                if (!res.ok) {
                    partnerLabel.textContent = res.status === 429
                        ? 'Too many skips — please wait a few seconds and tap Next Match.'
                        : 'Could not join video queue. Please tap Next Match to retry.';
                    try {
                        const errorData = await res.json();
                        if (errorData.error || errorData.message) partnerLabel.textContent = errorData.error || errorData.message;
                    } catch {
                        if (res.status !== 429) partnerLabel.textContent = res.status === 419
                            ? 'Your session expired. Refresh this page, then try again.'
                            : `CupTV could not start (HTTP ${res.status}). Please retry shortly.`;
                    }
                    nextBtn.disabled = false;
                    return;
                }

                const data = await res.json();
                if (!data.ok) {
                    partnerLabel.textContent = 'Unable to join match queue. Please try again.';
                    nextBtn.disabled = false;
                    return;
                }

                queueId = data.queue_id;
                nextBtn.disabled = false;

                const qEl = document.getElementById('liveQueueCount');
                if (qEl) qEl.textContent = String(data.waiting_count ?? 0);

                if (data.match) {
                    await initPeer(data.match);
                }

                pollTimer = setInterval(async () => {
                    if (!queueId || mySeq !== joinSeq) return;
                    try {
                        const pRes = await fetch(`${omeApp.dataset.pollUrl}?queue_id=${queueId}&after_signal=${lastSignal}&after_msg=${lastMsg}`);
                        if (!pRes.ok || mySeq !== joinSeq) return;
                        const pData = await pRes.json();
                        if (mySeq !== joinSeq) return;

                        if (qEl && pData.waiting_count !== undefined) qEl.textContent = String(pData.waiting_count);

                        if (pData.ended) {
                            partnerLabel.textContent = 'Partner left. Finding next match...';
                            isJoining = false;
                            joinQueue();
                            return;
                        }
                        if (pData.match && !roomId) {
                            await initPeer(pData.match);
                        }
                        for (const sig of pData.signals || []) {
                            lastSignal = Math.max(lastSignal, Number(sig.id));
                            const payload = JSON.parse(sig.payload);
                            if (sig.type === 'offer' && omePc) {
                                await omePc.setRemoteDescription(new RTCSessionDescription(payload));
                                await flushPendingIce();
                                const answer = await omePc.createAnswer();
                                await omePc.setLocalDescription(answer);
                                await fetch(omeApp.dataset.signalUrl, {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                                    body: JSON.stringify({ queue_id: queueId, type: 'answer', payload: JSON.stringify(answer) }),
                                });
                            } else if (sig.type === 'answer' && omePc) {
                                await omePc.setRemoteDescription(new RTCSessionDescription(payload));
                                await flushPendingIce();
                            } else if (sig.type === 'ice' && omePc) {
                                if (omePc.remoteDescription) {
                                    await omePc.addIceCandidate(new RTCIceCandidate(payload));
                                } else {
                                    pendingIce.push(payload);
                                }
                            }
                        }
                        for (const msg of pData.messages || []) {
                            lastMsg = Math.max(lastMsg, Number(msg.id));
                            appendOmeMsg(msg.sender_name, msg.text, Number(msg.sender_queue_id) === Number(queueId));
                        }
                    } catch {
                        // Keep poll loop resilient on transient network errors
                    }
                }, 1500);
            } catch {
                partnerLabel.textContent = 'Camera & microphone permission required for Live Video.';
                startBtn.disabled = false;
                nextBtn.disabled = true;
            } finally {
                isJoining = false;
            }
        };

        startBtn?.addEventListener('click', async () => {
            startBtn.disabled = true;
            await joinQueue();
        });

        nextBtn?.addEventListener('click', () => {
            joinQueue();
        });

        stopBtn?.addEventListener('click', async () => {
            clearInterval(pollTimer);
            resetPeer();
            if (queueId) {
                await fetch(omeApp.dataset.leaveUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ queue_id: queueId }),
                });
                queueId = null;
            }
            omeStream?.getTracks().forEach((t) => t.stop());
            omeStream = null;
            if (localOverlay) localOverlay.style.display = 'flex';
            startBtn.disabled = false;
            nextBtn.disabled = true;
            muteBtn.disabled = true;
            camBtn.disabled = true;
            stopBtn.disabled = true;
            partnerLabel.textContent = 'Click "Start Live Match" to connect';
        });

        muteBtn?.addEventListener('click', () => {
            const track = omeStream?.getAudioTracks()[0];
            if (track) {
                track.enabled = !track.enabled;
                muteBtn.textContent = track.enabled ? 'Mute' : 'Unmute';
            }
        });

        camBtn?.addEventListener('click', () => {
            const track = omeStream?.getVideoTracks()[0];
            if (track) {
                track.enabled = !track.enabled;
                camBtn.textContent = track.enabled ? 'Cam Off' : 'Cam On';
            }
        });

        const stageEl = document.getElementById('ometvVideosStage');
        const videosGrid = document.getElementById('ometvVideosGrid');
        const fullscreenBtn = document.getElementById('omeFullscreenBtn');
        const swapBtn = document.getElementById('omeSwapBtn');
        const reportModal = document.getElementById('omeReportModal');
        const reportForm = document.getElementById('omeReportForm');
        const reportCancel = document.getElementById('omeReportCancel');
        const reportReason = document.getElementById('omeReportReason');
        const reportDetails = document.getElementById('omeReportDetails');
        const reportPreviewImg = document.getElementById('omeReportPreviewImg');
        const reportNoFrame = document.getElementById('omeReportNoFrame');
        let capturedScreenshot = null;

        const captureRemoteFrame = () => {
            if (!remoteVideo || remoteVideo.readyState < 2 || !remoteVideo.videoWidth || !remoteVideo.videoHeight) {
                return null;
            }
            const maxW = 720;
            const scale = Math.min(1, maxW / remoteVideo.videoWidth);
            const w = Math.max(1, Math.round(remoteVideo.videoWidth * scale));
            const h = Math.max(1, Math.round(remoteVideo.videoHeight * scale));
            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            const ctx = canvas.getContext('2d');
            if (!ctx) return null;
            ctx.drawImage(remoteVideo, 0, 0, w, h);
            try {
                return canvas.toDataURL('image/jpeg', 0.75);
            } catch {
                return null;
            }
        };

        fullscreenBtn?.addEventListener('click', async () => {
            if (!stageEl) return;
            const isActive = stageEl.classList.contains('is-dual-fullscreen') || document.fullscreenElement === stageEl;
            if (isActive) {
                stageEl.classList.remove('is-dual-fullscreen');
                if (document.fullscreenElement === stageEl && document.exitFullscreen) {
                    await document.exitFullscreen().catch(() => {});
                }
                fullscreenBtn.textContent = 'Double Fullscreen';
                return;
            }
            stageEl.classList.add('is-dual-fullscreen');
            if (stageEl.requestFullscreen) {
                await stageEl.requestFullscreen().catch(() => {});
            }
            fullscreenBtn.textContent = 'Exit Fullscreen';
        });

        document.addEventListener('fullscreenchange', () => {
            if (stageEl && document.fullscreenElement !== stageEl) {
                stageEl.classList.remove('is-dual-fullscreen');
                if (fullscreenBtn) fullscreenBtn.textContent = 'Double Fullscreen';
            }
        });

        swapBtn?.addEventListener('click', () => {
            videosGrid?.classList.toggle('is-swapped');
        });

        reportBtn?.addEventListener('click', () => {
            if (!queueId) return;
            capturedScreenshot = captureRemoteFrame();
            if (capturedScreenshot && reportPreviewImg && reportNoFrame) {
                reportPreviewImg.src = capturedScreenshot;
                reportPreviewImg.hidden = false;
                reportNoFrame.hidden = true;
            } else if (reportPreviewImg && reportNoFrame) {
                reportPreviewImg.hidden = true;
                reportNoFrame.hidden = false;
            }
            if (reportModal) reportModal.hidden = false;
        });

        reportCancel?.addEventListener('click', () => {
            if (reportModal) reportModal.hidden = true;
            capturedScreenshot = null;
        });

        reportForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!queueId) return;
            const submitBtn = document.getElementById('omeReportSubmit');
            if (submitBtn) submitBtn.disabled = true;
            try {
                await fetch(omeApp.dataset.reportUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({
                        queue_id: queueId,
                        reason: reportReason?.value || 'Nudity or Sexual Content',
                        details: reportDetails?.value?.trim() || '',
                        screenshot: capturedScreenshot,
                    }),
                });
            } finally {
                if (submitBtn) submitBtn.disabled = false;
                if (reportDetails) reportDetails.value = '';
                if (reportModal) reportModal.hidden = true;
                capturedScreenshot = null;
                joinQueue();
            }
        });

        omeChatForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const text = omeChatInput.value.trim();
            if (!text || !queueId) return;
            omeChatInput.value = '';
            const res = await fetch(omeApp.dataset.chatUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ queue_id: queueId, message: text }),
            });
            const data = await res.json();
            if (!res.ok && data.error) {
                appendOmeMsg('Safety Guard', data.error, false);
            }
        });

        window.addEventListener('beforeunload', () => {
            if (queueId && navigator.sendBeacon) {
                const fd = new FormData();
                fd.append('queue_id', String(queueId));
                fd.append('_token', csrf);
                navigator.sendBeacon(omeApp.dataset.leaveUrl, fd);
            }
        });
    }

    // City & Cafe Explorer: interactive Google Maps switcher
    document.querySelectorAll('[data-city-cafe-explorer]').forEach((explorer) => {
        const frame = document.getElementById('cityCafeMapFrame');
        const mapSkeleton = document.querySelector('[data-map-skeleton]');
        const activeName = document.getElementById('cityMapActiveName');
        const activeArea = document.getElementById('cityMapActiveArea');
        const externalLink = document.getElementById('cityMapExternalLink');
        const cards = Array.from(explorer.querySelectorAll('[data-cafe-card]'));

        if (!frame || !cards.length) return;

        frame.addEventListener('load', () => {
            mapSkeleton?.classList.add('is-hidden');
        });
        setTimeout(() => mapSkeleton?.classList.add('is-hidden'), 1800);

        const focusCard = (card) => {
            const embedUrl = card.dataset.embedUrl;
            const name = card.dataset.cafeName;
            const area = card.dataset.cafeArea;
            const mapsUrl = card.dataset.mapsUrl;

            cards.forEach((c) => c.classList.remove('is-selected'));
            card.classList.add('is-selected');

            if (embedUrl && frame.getAttribute('src') !== embedUrl) {
                mapSkeleton?.classList.remove('is-hidden');
                frame.setAttribute('src', embedUrl);
            }
            if (activeName && name) activeName.textContent = name;
            if (activeArea && area) activeArea.textContent = area;
            if (externalLink && mapsUrl) externalLink.setAttribute('href', mapsUrl);
        };

        cards.forEach((card) => {
            const btn = card.querySelector('.js-focus-cafe-map');
            btn?.addEventListener('click', (e) => {
                e.stopPropagation();
                focusCard(card);
            });
            card.addEventListener('click', (e) => {
                if (e.target.closest('a, button')) return;
                focusCard(card);
            });
        });
    });

    // Automatic Geolocation -> Official City List Matcher (no custom free-text cities)
    document.querySelectorAll('[data-detect-location]').forEach((btn) => {
        const group = btn.closest('.form-group');
        const select = group?.querySelector('[data-city-select]');
        const statusEl = group?.querySelector('[data-location-status]');
        if (!select) return;

        const cityAliases = {
            delhi: 'New Delhi',
            'new delhi': 'New Delhi',
            bangalore: 'Bengaluru',
            bombay: 'Mumbai',
            calcutta: 'Kolkata',
            madras: 'Chennai',
            gurgaon: 'Gurugram',
            trivandrum: 'Thiruvananthapuram',
            cochin: 'Kochi',
            pondicherry: 'Puducherry',
            aurangabad: 'Chhatrapati Sambhajinagar',
            allahabad: 'Prayagraj',
            baroda: 'Vadodara',
            banaras: 'Varanasi',
            panjim: 'Panaji (Goa)',
            goa: 'Panaji (Goa)',
        };

        const setStatus = (msg, isError = false) => {
            if (!statusEl) return;
            statusEl.textContent = msg;
            statusEl.classList.toggle('is-error', isError);
        };

        btn.addEventListener('click', () => {
            if (!navigator.geolocation) {
                setStatus('Geolocation is not supported by your browser. Please pick your city.', true);
                return;
            }

            btn.disabled = true;
            const prevLabel = btn.textContent;
            btn.textContent = 'Detecting...';
            setStatus('Requesting location permission...');

            navigator.geolocation.getCurrentPosition(
                async (pos) => {
                    try {
                        const { latitude, longitude } = pos.coords;
                        const res = await fetch(
                            `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(latitude)}&lon=${encodeURIComponent(longitude)}`,
                            { headers: { Accept: 'application/json' } }
                        );
                        if (!res.ok) throw new Error('Reverse lookup failed');
                        const data = await res.json();
                        const addr = data.address || {};

                        const candidates = [
                            addr.city,
                            addr.town,
                            addr.municipality,
                            addr.city_district,
                            addr.state_district,
                            addr.county,
                            addr.village,
                        ]
                            .filter(Boolean)
                            .map((v) => String(v).trim());

                        const options = Array.from(select.options).filter((o) => o.value);
                        let matched = null;

                        for (const raw of candidates) {
                            const lower = raw.toLowerCase();
                            const aliased = cityAliases[lower];
                            if (aliased) {
                                matched = options.find((o) => o.value.toLowerCase() === aliased.toLowerCase());
                                if (matched) break;
                            }
                            matched = options.find((o) => o.value.toLowerCase() === lower);
                            if (matched) break;
                            matched = options.find(
                                (o) => lower.includes(o.value.toLowerCase()) || o.value.toLowerCase().includes(lower)
                            );
                            if (matched) break;
                        }

                        if (!matched && addr.state) {
                            const stateLower = String(addr.state).toLowerCase();
                            matched = options.find((o) => (o.dataset.state || '').toLowerCase() === stateLower);
                        }

                        if (matched) {
                            select.value = matched.value;
                            select.dispatchEvent(new Event('change', { bubbles: true }));
                            const stateLabel = matched.dataset.state || addr.state || '';
                            setStatus(`Detected: ${matched.value}${stateLabel ? ', ' + stateLabel : ''}`);
                        } else {
                            setStatus(
                                `Detected ${candidates[0] || addr.state || 'location'} — please select the nearest city from the list.`,
                                false
                            );
                        }
                    } catch {
                        setStatus('Could not look up your city automatically. Please select from the list.', true);
                    } finally {
                        btn.disabled = false;
                        btn.textContent = prevLabel;
                    }
                },
                (err) => {
                    btn.disabled = false;
                    btn.textContent = prevLabel;
                    if (err.code === 1) {
                        setStatus('Location permission denied. Please choose your city from the list.', true);
                    } else {
                        setStatus('Unable to detect location right now. Please select your city.', true);
                    }
                },
                { enableHighAccuracy: false, timeout: 10000, maximumAge: 300000 }
            );
        });
    });

    // Admin Dashboard Real-Time Analytics & Visitor Logs Poller (every 5 seconds)
    const adminLiveHost = document.querySelector('[data-admin-live-url]');
    if (adminLiveHost) {
        const liveUrl = adminLiveHost.dataset.adminLiveUrl;
        const dailyBarsEl = document.querySelector('[data-admin-daily-bars]');
        const locationsBodyEl = document.querySelector('[data-admin-locations-body]');
        const recentBodyEl = document.querySelector('[data-admin-recent-body]');

        const escHtml = (val) =>
            String(val ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');

        const refreshAdminLive = async () => {
            if (!liveUrl || document.hidden) return;
            try {
                const res = await fetch(liveUrl, { headers: { Accept: 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();

                document.querySelectorAll('[data-admin-stat]').forEach((el) => {
                    const key = el.dataset.adminStat;
                    if (key && data[key] !== undefined) {
                        el.textContent = String(data[key]);
                    }
                });

                if (dailyBarsEl && Array.isArray(data.daily_series) && data.daily_series.length) {
                    const maxDay = Math.max(1, ...data.daily_series.map((d) => Number(d.visits || 0)));
                    dailyBarsEl.innerHTML = data.daily_series
                        .map((day) => {
                            const visits = Number(day.visits || 0);
                            const uniq = Number(day.unique || 0);
                            const pct = visits > 0 ? Math.max(8, Math.round((visits / maxDay) * 100)) : 4;
                            return `<div class="admin-bar-col" title="${escHtml(day.label)}: ${visits} visits (${uniq} unique)">
                                <span class="admin-bar-count">${visits}</span>
                                <div class="admin-bar-track"><div class="admin-bar-fill" style="height:${pct}%"></div></div>
                                <span class="admin-bar-label">${escHtml(day.label)}</span>
                                <span class="muted-small">${uniq} uniq</span>
                            </div>`;
                        })
                        .join('');
                }

                if (locationsBodyEl && Array.isArray(data.top_locations)) {
                    if (data.top_locations.length === 0) {
                        locationsBodyEl.innerHTML =
                            '<tr><td colspan="4" class="muted-small">Visitor locations will populate automatically as traffic arrives.</td></tr>';
                    } else {
                        const maxLoc = Math.max(1, ...data.top_locations.map((l) => Number(l.visits || 0)));
                        locationsBodyEl.innerHTML = data.top_locations
                            .map((loc) => {
                                const w = Math.min(100, Math.round((Number(loc.visits || 0) / maxLoc) * 100));
                                return `<tr>
                                    <td>
                                        <strong>${escHtml(loc.city || 'Unknown')}</strong>
                                        <div class="muted-small">${escHtml(loc.region || '-')}</div>
                                        <div class="admin-progress-track"><div class="admin-progress-bar" style="width:${w}%"></div></div>
                                    </td>
                                    <td>${escHtml(loc.country || 'Unknown')}</td>
                                    <td><strong>${Number(loc.visits || 0)}</strong></td>
                                    <td>${Number(loc.unique_visitors || 0)}</td>
                                </tr>`;
                            })
                            .join('');
                    }
                }

                if (recentBodyEl && Array.isArray(data.recent_visitors)) {
                    if (data.recent_visitors.length === 0) {
                        recentBodyEl.innerHTML = '<tr><td colspan="6" class="muted-small">No visits logged yet.</td></tr>';
                    } else {
                        recentBodyEl.innerHTML = data.recent_visitors
                            .map((v) => {
                                const locSub = `${v.region ? escHtml(v.region) + ', ' : ''}${escHtml(v.country || 'Unknown')}`;
                                const userCell = v.user_name
                                    ? `<strong>${escHtml(v.user_name)}</strong><div class="muted-small">${escHtml(v.ip_address || '')}</div>`
                                    : `<span class="muted-small">Guest (${escHtml(v.ip_address || '-')})</span>`;
                                return `<tr>
                                    <td><strong>${escHtml(v.city || 'Unknown')}</strong><div class="muted-small">${locSub}</div></td>
                                    <td><code>${escHtml(v.path)}</code></td>
                                    <td><span class="admin-badge-soft">${escHtml(v.device_type)}</span></td>
                                    <td>${escHtml(v.referrer || 'Direct')}</td>
                                    <td>${userCell}</td>
                                    <td class="muted-small">${escHtml(v.time_ago || 'Just now')}</td>
                                </tr>`;
                            })
                            .join('');
                    }
                }
            } catch {
                // Keep admin dashboard resilient if network blips
            }
        };

        setInterval(refreshAdminLive, 5000);
    }

    // Interactive Love & Rashi Compatibility Calculator (/daily-rashifal)
    document.querySelectorAll('[data-rashi-calculator]').forEach((box) => {
        const selA = box.querySelector('[data-calc-sign-a]');
        const selB = box.querySelector('[data-calc-sign-b]');
        const titleEl = document.getElementById('calcResultTitle');
        const descEl = document.getElementById('calcResultDesc');
        const linkEl = document.getElementById('calcGuideLink');
        if (!selA || !selB) return;

        const harmonyMap = {
            'Air-Fire': [93, 'Fire enthusiasm fuels Air ideas, turning simple coffee chats into memorable plans.'],
            'Earth-Water': [94, 'Water empathy softens Earth structure, building steady trust and quiet comfort.'],
            'Earth-Fire': [82, 'Fire inspires vision while Earth turns big ideas into reliable, real-world dates.'],
            'Air-Water': [84, 'Combining reflection with intuition teaches both partners to listen and communicate clearly.'],
            'Air-Earth': [81, 'Thoughtful planning helps Air creativity and Earth dependability build lasting friendship first.'],
            'Fire-Water': [86, 'Passionate contrast and mutual discovery reward patience, warmth, and open dialogue.'],
        };

        const syncCalc = () => {
            const optA = selA.options[selA.selectedIndex];
            const optB = selB.options[selB.selectedIndex];
            if (!optA || !optB) return;

            const slugA = optA.value;
            const slugB = optB.value;
            const nameA = optA.dataset.name || slugA;
            const nameB = optB.dataset.name || slugB;
            const elA = optA.dataset.element || 'Fire';
            const elB = optB.dataset.element || 'Air';

            let score = 91;
            let detail = `Shared ${elA} energy creates effortless understanding and natural coffee-date flow.`;
            if (elA !== elB) {
                const pairKey = [elA, elB].sort().join('-');
                [score, detail] = harmonyMap[pairKey] || [85, detail];
            } else if (slugA === slugB) {
                score = 90;
                detail = `Two ${nameA} minds share identical instincts and instant conversational rhythm.`;
            }

            if (titleEl) titleEl.textContent = `${nameA} & ${nameB} - ${score}% Coffee Date Chemistry`;
            if (descEl) descEl.textContent = detail;
            if (linkEl) linkEl.setAttribute('href', `/astrology/${slugA}-and-${slugB}`);
        };

        selA.addEventListener('change', syncCalc);
        selB.addEventListener('change', syncCalc);
        syncCalc();
    });

    // Daily Mobile Rashifal Browser Notification Opt-In
    document.querySelectorAll('[data-daily-rashi-notify]').forEach((box) => {
        const sel = box.querySelector('[data-notify-rashi-select]');
        const btn = box.querySelector('[data-notify-rashi-btn]');
        const statusEl = box.querySelector('[data-notify-rashi-status]');
        if (!sel || !btn) return;

        const savedSlug = localStorage.getItem('cupdate_rashi_slug');
        if (savedSlug && Array.from(sel.options).some((o) => o.value === savedSlug)) {
            sel.value = savedSlug;
        }

        const sendRashiNotification = () => {
            const opt = sel.options[sel.selectedIndex];
            if (!opt) return;
            localStorage.setItem('cupdate_rashi_slug', opt.value);
            localStorage.setItem('cupdate_rashi_last_notified', new Date().toISOString().slice(0, 10));
            const body = opt.dataset.forecast || 'Your Daily Rashifal is ready on CupDate!';

            if ('Notification' in window && Notification.permission === 'granted') {
                new Notification('CupDate Daily Rashifal', {
                    body,
                    icon: '/images/cupdate-logo.svg',
                });
                if (statusEl) statusEl.textContent = `Daily alert active for ${opt.textContent}. Sent today’s Rashifal!`;
            } else if (statusEl) {
                statusEl.textContent = `Saved ${opt.textContent} - open CupDate daily for your personalized forecast.`;
            }
        };

        btn.addEventListener('click', async () => {
            if (!('Notification' in window)) {
                sendRashiNotification();
                return;
            }
            if (Notification.permission === 'granted') {
                sendRashiNotification();
                return;
            }
            if (Notification.permission !== 'denied') {
                const perm = await Notification.requestPermission();
                if (perm === 'granted') {
                    sendRashiNotification();
                    return;
                }
            }
            if (statusEl) {
                statusEl.textContent = 'Browser notifications are blocked - saved your Rashi on this device.';
            }
        });
    });

    // Homepage Interactive Demo Phone (Discover / Matches / Chat)
    document.querySelectorAll('[data-wine-demo]').forEach((demo) => {
        const view = demo.querySelector('[data-demo-view]');
        const tabs = Array.from(demo.querySelectorAll('[data-demo-tab]'));
        if (!view || !tabs.length) return;

        const profiles = [
            { n: 'Aanya', a: 26, j: 'Product designer', b: 'Filter coffee, long walks and terrible puns.', t: ['Design', 'Music'], c: '#D92D55', y: true },
            { n: 'Rohan', a: 29, j: 'Chef', b: 'I will cook if you choose the music.', t: ['Food', 'Travel'], c: '#1F5C56', y: true },
            { n: 'Meera', a: 27, j: 'Doctor', b: 'Weekend trekker and dog person.', t: ['Trekking', 'Dogs'], c: '#8A4B12', y: false },
            { n: 'Kabir', a: 31, j: 'Architect', b: 'Always looking for the best chai in town.', t: ['Cities', 'Film'], c: '#3D0C1F', y: true },
        ];
        let idx = 0;
        let tab = 'Discover';
        let who = null;
        let note = '';
        const matches = {};

        const mk = (tag, cls, text) => {
            const el = document.createElement(tag);
            if (cls) el.className = cls;
            if (text) el.textContent = text;
            return el;
        };

        const render = () => {
            view.textContent = '';
            tabs.forEach((b) => b.setAttribute('aria-selected', String(b.dataset.demoTab === tab)));

            if (tab === 'Discover') {
                const p = profiles[idx];
                if (p) {
                    const ph = mk('div', 'wine-demo-photo', `${p.n}, ${p.a}`);
                    ph.style.background = p.c;
                    const tags = mk('div', 'wine-demo-tags');
                    p.t.forEach((tag) => tags.append(mk('span', '', tag)));
                    const actions = mk('div', 'city-cafe-actions');
                    const passBtn = mk('button', 'btn btn-outline btn-sm', 'Pass');
                    const likeBtn = mk('button', 'btn btn-pink btn-sm', 'Like');
                    passBtn.type = 'button';
                    likeBtn.type = 'button';
                    passBtn.onclick = () => swipe(false);
                    likeBtn.onclick = () => swipe(true);
                    actions.append(passBtn, likeBtn);
                    view.append(ph, mk('strong', '', p.j), mk('p', 'muted-small', p.b), tags, actions);
                } else {
                    const resetBtn = mk('button', 'btn btn-pink btn-sm', 'Start again');
                    resetBtn.type = 'button';
                    resetBtn.onclick = () => {
                        idx = 0;
                        note = '';
                        render();
                    };
                    view.append(mk('p', '', 'You have seen every sample profile.'), resetBtn);
                }
                if (note) {
                    const n = mk('p', 'muted-small', note);
                    n.setAttribute('aria-live', 'polite');
                    view.append(n);
                }
            } else if (tab === 'Matches') {
                const names = Object.keys(matches);
                if (!names.length) {
                    view.append(mk('p', 'muted-small', 'No matches yet. Like someone in Discover to open chat.'));
                } else {
                    names.forEach((name) => {
                        const b = mk('button', 'btn btn-outline btn-sm', `Chat with ${name}`);
                        b.type = 'button';
                        b.onclick = () => {
                            who = name;
                            tab = 'Chat';
                            render();
                        };
                        view.append(b);
                    });
                }
            } else {
                if (!who) {
                    view.append(mk('p', 'muted-small', 'Choose a match in Matches, then say hello.'));
                    return;
                }
                const target = who;
                view.append(mk('strong', '', target));
                matches[target].forEach((m) => {
                    view.append(mk('div', 'wine-demo-msg' + (m[0] ? ' is-me' : ''), m[1]));
                });
                const input = mk('input');
                input.type = 'text';
                input.placeholder = 'Write a message...';
                input.setAttribute('aria-label', 'Demo message');
                const sendBtn = mk('button', 'btn btn-pink btn-sm', 'Send');
                sendBtn.type = 'button';
                const send = () => {
                    const val = input.value.trim();
                    if (!val) return;
                    input.value = '';
                    matches[target].push([1, val]);
                    render();
                    setTimeout(() => {
                        matches[target].push([0, 'Sounds lovely. Coffee on Saturday?']);
                        if (tab === 'Chat' && who === target) render();
                    }, 600);
                };
                input.onkeydown = (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        send();
                    }
                };
                sendBtn.onclick = send;
                view.append(input, sendBtn);
            }
        };

        const swipe = (like) => {
            const p = profiles[idx];
            if (!p) return;
            if (like && p.y) {
                matches[p.n] = [[0, 'Hi! Are you a coffee or a chai person?']];
                note = `It is a match with ${p.n}! Open Matches to say hello.`;
            } else {
                note = like ? `Like sent to ${p.n}.` : `You passed on ${p.n}.`;
            }
            idx++;
            render();
        };

        tabs.forEach((b) => {
            b.addEventListener('click', () => {
                tab = b.dataset.demoTab;
                render();
            });
        });

        render();
    });
});
