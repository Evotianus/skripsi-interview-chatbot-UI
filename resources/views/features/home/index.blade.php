<x-template title="Homepage">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Sora:wght@300;400;600;700&display=swap');

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Sora', sans-serif;
            background: #0d0f14;
        }

        .sidebar {
            background: #13151c;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
        }

        .sidebar-label {
            font-size: 0.7rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #5a5f7a;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        /* ── Model Tabs ── */
        .model-tabs {
            display: flex;
            background: #1a1d27;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 3px;
            gap: 2px;
        }

        .model-tab {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 0.42rem 0.5rem;
            border-radius: 7px;
            border: none;
            background: transparent;
            color: #5a5f7a;
            font-family: 'Sora', sans-serif;
            font-size: 0.72rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .model-tab .tab-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            flex-shrink: 0;
            opacity: 0.4;
            transition: opacity 0.2s;
        }

        .model-tab.rag-tab .tab-dot {
            background: #3b82f6;
        }

        .model-tab.std-tab .tab-dot {
            background: #a855f7;
        }

        .model-tab.rag-tab.active {
            background: rgba(59, 130, 246, 0.12);
            color: #93c5fd;
            font-weight: 600;
            box-shadow: 0 0 0 1px rgba(59, 130, 246, 0.25);
        }

        .model-tab.std-tab.active {
            background: rgba(168, 85, 247, 0.12);
            color: #d8b4fe;
            font-weight: 600;
            box-shadow: 0 0 0 1px rgba(168, 85, 247, 0.25);
        }

        .model-tab.active .tab-dot {
            opacity: 1;
        }

        /* ── Top Progress Bar ── */
        #progress-wrap {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 10;
            display: none;
        }

        #progress-track-top {
            width: 100%;
            height: 3px;
            background: rgba(255, 255, 255, 0.04);
        }

        #progress-fill-top {
            height: 100%;
            background: linear-gradient(90deg, #7353eb, #a374f7);
            width: 0%;
            transition: width 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }

        #progress-info {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 0.6rem;
            padding: 0.3rem 1.25rem 0.3rem;
            background: rgba(13, 15, 20, 0.6);
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        }

        #progress-sub {
            font-size: 0.6rem;
            color: #3d4160;
            font-family: 'DM Mono', monospace;
        }

        #progress-pct {
            font-size: 0.6rem;
            font-family: 'DM Mono', monospace;
            color: #7353eb;
            font-weight: 500;
        }

        /* ── Chat area ── */
        .chat-section {
            background: #0d0f14;
            transition: background-image 0.4s;
            position: relative;
        }

        .chat-section.rag-mode {
            background-image: radial-gradient(ellipse 60% 40% at 70% 10%, rgba(59, 130, 246, 0.07) 0%, transparent 60%), radial-gradient(ellipse 40% 30% at 20% 80%, rgba(59, 130, 246, 0.04) 0%, transparent 50%);
        }

        .chat-section.std-mode {
            background-image: radial-gradient(ellipse 60% 40% at 70% 10%, rgba(115, 83, 235, 0.08) 0%, transparent 60%), radial-gradient(ellipse 40% 30% at 20% 80%, rgba(163, 116, 247, 0.05) 0%, transparent 50%);
        }

        #message-container {
            scrollbar-width: none;
        }

        #message-container::-webkit-scrollbar {
            display: none;
        }

        .placeholder-title {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #c8cde8, #7353eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .placeholder-sub {
            color: #3d4160;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        /* ── User bubble ── */
        .bubble-user {
            background: linear-gradient(135deg, #7353eb, #9b6bf5);
            color: #fff;
            border-radius: 18px 18px 4px 18px;
            padding: 0.65rem 1rem;
            max-width: 22rem;
            font-size: 0.875rem;
            line-height: 1.55;
            box-shadow: 0 4px 20px rgba(115, 83, 235, 0.35);
            animation: slideInRight 0.25s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        }

        /* ── Interviewer bubble ── */
        .interviewer-row {
            display: flex;
            align-items: flex-end;
            gap: 10px;
        }

        .bubble-interviewer {
            background: #13151e;
            border: 1px solid rgba(115, 83, 235, 0.2);
            border-radius: 18px 18px 18px 4px;
            padding: 0.75rem 1.1rem;
            max-width: 24rem;
            font-size: 0.875rem;
            line-height: 1.65;
            color: #c8cde8;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.04);
            animation: slideInLeft 0.3s cubic-bezier(0.34, 1.46, 0.64, 1) both;
        }

        .bubble-interviewer::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(115, 83, 235, 0.08), transparent);
            animation: shimmerSweep 0.8s 0.1s ease-out forwards;
        }

        @keyframes shimmerSweep {
            to {
                left: 150%;
            }
        }

        .bubble-interviewer::after {
            content: '';
            position: absolute;
            left: 0;
            top: 15%;
            height: 70%;
            width: 2px;
            background: linear-gradient(180deg, transparent, #7353eb, transparent);
            border-radius: 2px;
        }

        .rag-mode .bubble-interviewer {
            border-color: rgba(59, 130, 246, 0.25);
        }

        .rag-mode .bubble-interviewer::after {
            background: linear-gradient(180deg, transparent, #3b82f6, transparent);
        }

        .std-mode .bubble-interviewer {
            border-color: rgba(115, 83, 235, 0.2);
        }

        .std-mode .bubble-interviewer::after {
            background: linear-gradient(180deg, transparent, #7353eb, transparent);
        }

        .bubble-interviewer.is-followup {
            border-color: rgba(240, 160, 80, 0.3) !important;
        }

        .bubble-interviewer.is-followup::after {
            background: linear-gradient(180deg, transparent, #f0a050, transparent) !important;
        }

        /* ── Model badge ── */
        .model-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.58rem;
            font-family: 'DM Mono', monospace;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            border-radius: 4px;
            padding: 0.12rem 0.38rem;
            margin-bottom: 0.35rem;
            width: fit-content;
        }

        .model-badge.rag {
            color: #93c5fd;
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.22);
        }

        .model-badge.std {
            color: #d8b4fe;
            background: rgba(168, 85, 247, 0.1);
            border: 1px solid rgba(168, 85, 247, 0.22);
        }

        .model-badge-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
        }

        .model-badge.rag .model-badge-dot {
            background: #3b82f6;
        }

        .model-badge.std .model-badge-dot {
            background: #a855f7;
        }

        /* ── Follow-up badge ── */
        .followup-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.6rem;
            font-family: 'DM Mono', monospace;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #f0a050;
            background: rgba(240, 160, 80, 0.1);
            border: 1px solid rgba(240, 160, 80, 0.25);
            border-radius: 5px;
            padding: 0.14rem 0.42rem;
            margin-bottom: 0.45rem;
        }

        .followup-badge svg {
            flex-shrink: 0;
        }

        .bubble-interviewer .iv-text {
            display: inline;
        }

        /* ── Typing indicator ── */
        .typing-bubble {
            background: #13151e;
            border: 1px solid rgba(115, 83, 235, 0.2);
            border-radius: 18px 18px 18px 4px;
            padding: 0.75rem 1.1rem;
            display: flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.4);
            animation: slideInLeft 0.3s cubic-bezier(0.34, 1.46, 0.64, 1) both;
        }

        .typing-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #7353eb;
            animation: typingBounce 1.2s ease-in-out infinite;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.18s;
            background: #9b6bf5;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.36s;
            background: #c08fff;
        }

        @keyframes typingBounce {

            0%,
            60%,
            100% {
                transform: translateY(0);
                opacity: 0.5;
            }

            30% {
                transform: translateY(-6px);
                opacity: 1;
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(20px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        @keyframes avatarSpin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* ── Input bar ── */
        .input-bar {
            background: #13151e;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 0.6rem 0.6rem 0.6rem 1rem;
            display: flex;
            gap: 0.5rem;
            align-items: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            transition: border-color 0.2s, box-shadow 0.2s, opacity 0.2s;
        }

        .input-bar.disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        .input-bar:not(.disabled):focus-within {
            border-color: rgba(115, 83, 235, 0.5);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4), 0 0 0 3px rgba(115, 83, 235, 0.12);
        }

        #chat-input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: #c8cde8;
            font-family: 'Sora', sans-serif;
            font-size: 0.875rem;
            caret-color: #7353eb;
        }

        #chat-input::placeholder {
            color: #3d4160;
        }

        #chat-input:disabled {
            cursor: not-allowed;
        }

        .send-btn {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #7353eb, #a374f7);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.15s, box-shadow 0.15s;
            box-shadow: 0 4px 12px rgba(115, 83, 235, 0.4);
            flex-shrink: 0;
        }

        .send-btn:hover:not(:disabled) {
            transform: scale(1.08);
            box-shadow: 0 6px 18px rgba(115, 83, 235, 0.55);
        }

        .send-btn:active:not(:disabled) {
            transform: scale(0.95);
        }

        .send-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        #notification {
            font-family: 'Sora', sans-serif;
            font-size: 0.8rem;
            border-radius: 10px;
            backdrop-filter: blur(8px);
        }

        .no-scrollbar {
            scrollbar-width: none;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        /* ══════════════════════════════════ RESULTS PANEL ══════════════════════════════════ */
        #results-panel {
            position: fixed;
            inset: 0;
            z-index: 100;
            display: flex;
            align-items: stretch;
            background: rgba(8, 9, 14, 0.82);
            backdrop-filter: blur(5px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.35s ease;
        }

        #results-panel.visible {
            opacity: 1;
            pointer-events: all;
        }

        .results-drawer {
            margin-left: auto;
            width: min(800px, 100vw);
            height: 100%;
            background: #0f111a;
            border-left: 1px solid rgba(115, 83, 235, 0.18);
            display: flex;
            flex-direction: column;
            transform: translateX(50px);
            transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            box-shadow: -32px 0 80px rgba(0, 0, 0, 0.55);
        }

        #results-panel.visible .results-drawer {
            transform: translateX(0);
        }

        .results-header {
            padding: 1.75rem 2.25rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            background: linear-gradient(180deg, #13151e 0%, #0f111a 100%);
            flex-shrink: 0;
        }

        .results-header-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .results-title {
            font-size: 1.35rem;
            font-weight: 700;
            background: linear-gradient(135deg, #e8eaff, #a374f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        .results-meta {
            font-size: 0.7rem;
            color: #5a5f7a;
            font-family: 'DM Mono', monospace;
            letter-spacing: 0.08em;
            margin-top: 0.3rem;
        }

        .rp-close-btn {
            width: 32px;
            height: 32px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 8px;
            color: #5a5f7a;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, color 0.2s;
            flex-shrink: 0;
        }

        .rp-close-btn:hover {
            background: rgba(255, 255, 255, 0.09);
            color: #c8cde8;
        }

        .score-strip {
            display: flex;
            gap: 1.25rem;
            align-items: center;
        }

        .overall-score-ring {
            position: relative;
            width: 72px;
            height: 72px;
            flex-shrink: 0;
        }

        .overall-score-ring svg {
            transform: rotate(-90deg);
        }

        .score-ring-label {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .score-ring-num {
            font-size: 1rem;
            font-weight: 700;
            color: #c8cde8;
            font-family: 'DM Mono', monospace;
            line-height: 1;
        }

        .score-ring-max {
            font-size: 0.55rem;
            color: #5a5f7a;
            font-family: 'DM Mono', monospace;
        }

        .score-strip-info {
            flex: 1;
        }

        .score-strip-label {
            font-size: 0.65rem;
            color: #5a5f7a;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            font-family: 'DM Mono', monospace;
            margin-bottom: 0.45rem;
        }

        .mini-bars {
            display: flex;
            gap: 3px;
            align-items: flex-end;
            height: 30px;
        }

        .mini-bar {
            flex: 1;
            border-radius: 3px 3px 0 0;
            background: rgba(255, 255, 255, 0.04);
            position: relative;
            overflow: hidden;
            min-width: 6px;
        }

        .mini-bar-fill {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            border-radius: 3px 3px 0 0;
            height: 0%;
        }

        .results-body {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem 2.25rem 2.5rem;
            scrollbar-width: thin;
            scrollbar-color: rgba(115, 83, 235, 0.25) transparent;
        }

        .results-body::-webkit-scrollbar {
            width: 3px;
        }

        .results-body::-webkit-scrollbar-track {
            background: transparent;
        }

        .results-body::-webkit-scrollbar-thumb {
            background: rgba(115, 83, 235, 0.25);
            border-radius: 3px;
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .q-card {
            background: #13151e;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 14px;
            margin-bottom: 0.75rem;
            overflow: hidden;
            transition: border-color 0.2s, box-shadow 0.2s;
            animation: fadeSlideUp 0.35s both;
        }

        .q-card:hover {
            border-color: rgba(115, 83, 235, 0.2);
        }

        .q-card.open {
            border-color: rgba(115, 83, 235, 0.3);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.35);
        }

        .q-card-header {
            padding: 0.9rem 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            cursor: pointer;
            user-select: none;
        }

        .q-num-badge {
            font-size: 0.62rem;
            font-family: 'DM Mono', monospace;
            color: #7353eb;
            background: rgba(115, 83, 235, 0.1);
            border: 1px solid rgba(115, 83, 235, 0.22);
            border-radius: 6px;
            padding: 0.18rem 0.4rem;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .q-num-badge.followup {
            color: #f0a050;
            background: rgba(240, 160, 80, 0.1);
            border-color: rgba(240, 160, 80, 0.22);
        }

        .q-preview {
            flex: 1;
            font-size: 0.78rem;
            color: #6870a0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .q-score-pill {
            font-size: 0.68rem;
            font-family: 'DM Mono', monospace;
            font-weight: 600;
            border-radius: 20px;
            padding: 0.18rem 0.55rem;
            flex-shrink: 0;
        }

        .rp-score-0 {
            background: rgba(239, 68, 68, .1);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, .22);
        }

        .rp-score-1 {
            background: rgba(251, 146, 60, .1);
            color: #fb923c;
            border: 1px solid rgba(251, 146, 60, .22);
        }

        .rp-score-2 {
            background: rgba(250, 204, 21, .1);
            color: #facc15;
            border: 1px solid rgba(250, 204, 21, .22);
        }

        .rp-score-3 {
            background: rgba(52, 211, 153, .1);
            color: #34d399;
            border: 1px solid rgba(52, 211, 153, .22);
        }

        .rp-score-hi {
            background: rgba(52, 211, 153, .12);
            color: #6ee7b7;
            border: 1px solid rgba(52, 211, 153, .28);
        }

        .q-chevron {
            color: #3d4160;
            transition: transform 0.25s;
            flex-shrink: 0;
        }

        .q-card.open .q-chevron {
            transform: rotate(180deg);
        }

        .q-card-body {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.38s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .q-card.open .q-card-body {
            max-height: 900px;
        }

        .q-card-inner {
            padding: 0 1.1rem 1.1rem;
        }

        .q-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.04);
            margin-bottom: 1rem;
        }

        .qa-block {
            margin-bottom: 0.9rem;
        }

        .qa-label {
            font-size: 0.62rem;
            font-family: 'DM Mono', monospace;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #5a5f7a;
            margin-bottom: 0.3rem;
        }

        .qa-question {
            font-size: 0.8rem;
            color: #c8cde8;
            line-height: 1.65;
        }

        .qa-answer {
            font-size: 0.8rem;
            color: #7880a8;
            line-height: 1.65;
            font-style: italic;
        }

        .score-bar-wrap {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .score-bar-track {
            flex: 1;
            height: 4px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 4px;
            overflow: hidden;
        }

        .score-bar-fill {
            height: 100%;
            border-radius: 4px;
            width: 0%;
            transition: width 0.75s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .score-bar-val {
            font-size: 0.68rem;
            font-family: 'DM Mono', monospace;
            color: #5a5f7a;
            white-space: nowrap;
        }

        .fb-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.65rem;
        }

        .fb-section {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 10px;
            padding: 0.8rem;
        }

        .fb-section-label {
            font-size: 0.6rem;
            font-family: 'DM Mono', monospace;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-bottom: 0.4rem;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .fb-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .label-strengths {
            color: #34d399;
        }

        .label-strengths .fb-dot {
            background: #34d399;
        }

        .label-weaknesses {
            color: #f87171;
        }

        .label-weaknesses .fb-dot {
            background: #f87171;
        }

        .label-suggestions {
            color: #60a5fa;
        }

        .label-suggestions .fb-dot {
            background: #60a5fa;
        }

        .label-raw {
            color: #a374f7;
        }

        .label-raw .fb-dot {
            background: #a374f7;
        }

        .fb-text {
            font-size: 0.77rem;
            color: #8890b0;
            line-height: 1.6;
        }

        .fb-empty {
            color: #3d4160;
            font-style: italic;
        }

        .fb-full {
            grid-column: 1 / -1;
        }

        /* ── View Results Button ── */
        .view-results-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 0.5rem 0.75rem;
            background: rgba(115, 83, 235, 0.08);
            border: 1px solid rgba(115, 83, 235, 0.22);
            border-radius: 9px;
            color: #a374f7;
            font-family: 'Sora', sans-serif;
            font-size: 0.72rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s, border-color 0.2s, box-shadow 0.2s;
            position: relative;
        }

        .view-results-btn:hover {
            background: rgba(115, 83, 235, 0.15);
            border-color: rgba(115, 83, 235, 0.4);
            box-shadow: 0 0 0 3px rgba(115, 83, 235, 0.08);
        }

        .view-results-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #7353eb;
            margin-left: auto;
            box-shadow: 0 0 6px #7353eb;
            animation: resultsPulse 2s ease-in-out infinite;
        }

        @keyframes resultsPulse {

            0%,
            100% {
                opacity: 0.5;
                box-shadow: 0 0 4px #7353eb;
            }

            50% {
                opacity: 1;
                box-shadow: 0 0 10px #a374f7;
            }
        }

        /* ── Sistem B Loading Screen ── */
        .std-load-ring {
            width: 48px;
            height: 48px;
            border: 3px solid rgba(168, 85, 247, 0.15);
            border-top-color: #a855f7;
            border-right-color: #d8b4fe;
            border-radius: 50%;
            animation: avatarSpin 0.9s linear infinite;
        }

        .std-load-label {
            font-size: 0.95rem;
            font-weight: 600;
            background: linear-gradient(135deg, #d8b4fe, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: stdPulse 1.8s ease-in-out infinite;
        }

        .std-load-sub {
            font-size: 0.72rem;
            color: #3d4160;
            font-family: 'DM Mono', monospace;
            letter-spacing: 0.06em;
        }

        @keyframes stdPulse {

            0%,
            100% {
                opacity: 0.6;
            }

            50% {
                opacity: 1;
            }
        }

        /* ══════════════════════════════════ RESPONSIVE ══════════════════════════════════ */
        @media (max-width: 768px) {

            /* Hide desktop sidebar */
            .sidebar {
                display: none;
            }

            /* Chat section full width, no huge horizontal padding */
            .chat-section {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }

            /* Message container bottom padding to clear input + bottom nav */
            #message-container {
                padding-bottom: 9rem !important;
            }

            /* Input bar stretches full width with small margin */
            .absolute.bottom-0.left-0.right-0.p-4.mx-48.mb-4 {
                margin-left: 0 !important;
                margin-right: 0 !important;
                margin-bottom: 0 !important;
                padding: 0.5rem 0.75rem !important;
                bottom: 3.5rem !important;
            }

            /* Chat bubbles max width */
            .bubble-user {
                max-width: 80vw;
            }

            .bubble-interviewer {
                max-width: 82vw;
            }

            /* Results drawer full width on mobile */
            .results-drawer {
                width: 100vw !important;
                border-left: none !important;
                border-top: 1px solid rgba(115, 83, 235, 0.18);
                border-radius: 18px 18px 0 0;
                margin-top: auto;
                height: 92vh !important;
            }

            #results-panel {
                align-items: flex-end;
            }

            .results-drawer {
                transform: translateY(50px) !important;
            }

            #results-panel.visible .results-drawer {
                transform: translateY(0) !important;
            }

            .results-header {
                padding: 1.25rem 1.25rem 1rem !important;
            }

            .results-body {
                padding: 1rem 1.25rem 2rem !important;
            }

            /* Progress bar info padding */
            #progress-info {
                padding: 0.3rem 0.75rem !important;
            }
        }

        /* ── Mobile Bottom Nav ── */
        #mobile-nav {
            display: none;
        }

        @media (max-width: 768px) {
            #mobile-nav {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 50;
                background: #13151c;
                border-top: 1px solid rgba(255, 255, 255, 0.06);
                height: 3.5rem;
                align-items: stretch;
            }

            .mob-nav-btn {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 3px;
                border: none;
                background: transparent;
                color: #5a5f7a;
                font-family: 'Sora', sans-serif;
                font-size: 0.6rem;
                font-weight: 500;
                cursor: pointer;
                transition: color 0.2s;
                position: relative;
            }

            .mob-nav-btn.active-rag {
                color: #93c5fd;
            }

            .mob-nav-btn.active-std {
                color: #d8b4fe;
            }

            .mob-nav-btn.active-results {
                color: #a374f7;
            }

            .mob-nav-dot {
                width: 4px;
                height: 4px;
                border-radius: 50%;
                position: absolute;
                top: 8px;
            }

            .mob-nav-btn.active-rag .mob-nav-dot {
                background: #3b82f6;
            }

            .mob-nav-btn.active-std .mob-nav-dot {
                background: #a855f7;
            }

            .mob-nav-btn.active-results .mob-nav-dot {
                background: #7353eb;
                box-shadow: 0 0 6px #7353eb;
                animation: resultsPulse 2s ease-in-out infinite;
            }

            .mob-nav-divider {
                width: 1px;
                background: rgba(255, 255, 255, 0.05);
                margin: 0.6rem 0;
            }

            #mob-results-btn {
                display: none;
            }

            #mob-results-btn.visible {
                display: flex;
            }
        }

        /* ── Init overlay ── */
        #init-overlay {
            position: fixed;
            inset: 0;
            z-index: 200;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            background: #0d0f14;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        #init-overlay.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .init-spinner {
            width: 40px;
            height: 40px;
            border: 3px solid rgba(115, 83, 235, 0.15);
            border-top-color: #7353eb;
            border-radius: 50%;
            animation: avatarSpin 0.75s linear infinite;
        }

        .init-label {
            font-size: 0.78rem;
            color: #5a5f7a;
            font-family: 'DM Mono', monospace;
            letter-spacing: 0.1em;
        }
    </style>

    <div id="init-overlay">
        <div class="init-spinner"></div>
        <div class="init-label">Memulai wawancara...</div>
    </div>

    <div class="flex h-screen">

        {{-- Sidebar --}}
        <section class="sidebar w-1/5 flex flex-col p-6 space-y-5 mt-3">

            <div>
                <p class="sidebar-label">Model</p>
                <div class="model-tabs">
                    <button class="model-tab rag-tab active" id="tab-rag" onclick="switchModel('rag')">
                        <span class="tab-dot"></span>
                        Sistem A
                    </button>
                    <button class="model-tab std-tab" id="tab-std" onclick="switchModel('std')">
                        <span class="tab-dot"></span>
                        Sistem B
                    </button>
                </div>
            </div>

            <div id="view-results-wrap" style="display:none;">
                <p class="sidebar-label">Hasil</p>
                <button class="view-results-btn" id="view-results-btn" onclick="toggleResults()">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M9 17H4a2 2 0 01-2-2V5a2 2 0 012-2h16a2 2 0 012 2v10a2 2 0 01-2 2h-5" />
                        <polyline points="12 17 12 21" />
                        <line x1="8" y1="21" x2="16" y2="21" />
                    </svg>
                    Lihat Hasil
                    <span class="view-results-dot"></span>
                </button>
            </div>

        </section>

        {{-- Chat --}}
        <section class="chat-section rag-mode flex-1 flex flex-col relative px-48" id="chat-section">

            <!-- Top Progress Bar -->
            <div id="progress-wrap">
                <div id="progress-track-top">
                    <div id="progress-fill-top"></div>
                </div>
                <div id="progress-info">
                    <span id="progress-sub"></span>
                    <span id="progress-pct">0%</span>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto no-scrollbar p-6 space-y-4 pb-36 relative" id="message-container">
                <div id="placeholder"
                    class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
                    <p class="placeholder-title">Siap untuk wawancara?</p>
                    <p class="placeholder-sub">Memuat sesi wawancara...</p>
                </div>
            </div>

            <div id="chat-blocker" class="absolute inset-0 z-20"></div>

            <div class="absolute bottom-0 left-0 right-0 p-4 mx-48 mb-4">
                <div class="input-bar disabled" id="input-bar">
                    <input id="chat-input" type="text" placeholder="Ketik jawaban Anda..." disabled />
                    <button id="send-btn" class="send-btn" disabled>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="white">
                            <path
                                d="M15.1999 10.4899L13.2299 8.51993L10.0199 5.30993C9.33993 4.63993 8.17993 5.11993 8.17993 6.07993V12.3099V17.9199C8.17993 18.8799 9.33993 19.3599 10.0199 18.6799L15.1999 13.4999C16.0299 12.6799 16.0299 11.3199 15.1999 10.4899Z" />
                        </svg>
                    </button>
                </div>
            </div>
        </section>
    </div>

    <div id="notification"
        class="absolute top-4 right-4 bg-red-500 text-white px-4 py-2 rounded shadow-lg opacity-0 transition-opacity duration-300">
    </div>

    <!-- Mobile Bottom Nav -->
    <nav id="mobile-nav">
        <button class="mob-nav-btn active-rag" id="mob-tab-rag" onclick="switchModel('rag')">
            <span class="mob-nav-dot"></span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2">
                <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" />
            </svg>
            Sistem A
        </button>
        <div class="mob-nav-divider"></div>
        <button class="mob-nav-btn" id="mob-tab-std" onclick="switchModel('std')">
            <span class="mob-nav-dot"></span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2">
                <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" />
            </svg>
            Sistem B
        </button>
        <div class="mob-nav-divider" id="mob-results-divider" style="display:none;"></div>
        <button class="mob-nav-btn" id="mob-results-btn" onclick="toggleResults()">
            <span class="mob-nav-dot"></span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
            </svg>
            Hasil
        </button>
    </nav>

    <!-- RESULTS PANEL -->
    <div id="results-panel">
        <div class="results-drawer">
            <div class="results-header">
                <div class="results-header-top">
                    <div>
                        <div class="results-title">Hasil Wawancara</div>
                        <div class="results-meta" id="results-meta-label">Memuat...</div>
                    </div>
                    <button class="rp-close-btn" id="close-results">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <path d="M18 6L6 18M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="score-strip">
                    <div class="overall-score-ring">
                        <svg width="72" height="72" viewBox="0 0 72 72">
                            <defs>
                                <linearGradient id="ringGrad" x1="0" y1="0" x2="1"
                                    y2="1">
                                    <stop offset="0%" stop-color="#7353eb" />
                                    <stop offset="100%" stop-color="#c08fff" />
                                </linearGradient>
                            </defs>
                            <circle cx="36" cy="36" r="30" fill="none"
                                stroke="rgba(115,83,235,0.1)" stroke-width="5" />
                            <circle id="score-ring-arc" cx="36" cy="36" r="30" fill="none"
                                stroke="url(#ringGrad)" stroke-width="5" stroke-linecap="round"
                                stroke-dasharray="188.5" stroke-dashoffset="188.5"
                                style="transition:stroke-dashoffset 1.1s cubic-bezier(0.22,1,0.36,1) 0.3s;" />
                        </svg>
                        <div class="score-ring-label">
                            <span class="score-ring-num" id="score-ring-num">—</span>
                            <span class="score-ring-max">/ 10</span>
                        </div>
                    </div>
                    <div class="score-strip-info">
                        <div class="score-strip-label">Skor per pertanyaan</div>
                        <div class="mini-bars" id="mini-bars"></div>
                    </div>
                </div>
            </div>
            <div class="results-body" id="results-body"></div>
        </div>
    </div>

    <script>
        const container = document.getElementById('message-container');
        const input = document.getElementById('chat-input');
        const sendBtn = document.getElementById('send-btn');
        const inputBar = document.getElementById('input-bar');
        const notification = document.getElementById('notification');
        const initOverlay = document.getElementById('init-overlay');
        const progressWrap = document.getElementById('progress-wrap');
        const progressFillTop = document.getElementById('progress-fill-top');
        const progressPct = document.getElementById('progress-pct');
        const progressSub = document.getElementById('progress-sub');
        const chatSection = document.getElementById('chat-section');

        // Per-model state
        const modelState = {
            rag: {
                started: false,
                html: '',
                progress: null
            },
            std: {
                started: false,
                html: '',
                progress: null
            }
        };

        let currentModel = 'rag';
        let pendingSwitchToStd = false;

        function syncMobileNav(model) {
            const mobRag = document.getElementById('mob-tab-rag');
            const mobStd = document.getElementById('mob-tab-std');
            if (!mobRag) return;
            mobRag.className = 'mob-nav-btn' + (model === 'rag' ? ' active-rag' : '');
            mobStd.className = 'mob-nav-btn' + (model === 'std' ? ' active-std' : '');
        }

        function switchModel(model) {
            if (model === currentModel) return;

            // Save current messages
            modelState[currentModel].html = container.innerHTML;

            currentModel = model;

            document.getElementById('tab-rag').classList.toggle('active', model === 'rag');
            document.getElementById('tab-std').classList.toggle('active', model === 'std');
            syncMobileNav(model);

            chatSection.classList.remove('rag-mode', 'std-mode');
            chatSection.classList.add(model + '-mode');

            // Restore saved messages
            if (modelState[model].html) {
                container.innerHTML = modelState[model].html;
                container.scrollTop = container.scrollHeight;
            } else {
                container.innerHTML = `<div id="placeholder" class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
                    <p class="placeholder-title">Memuat...</p></div>`;
            }

            // Restore progress
            if (modelState[model].progress) {
                updateProgress(modelState[model].progress, false);
            } else {
                progressWrap.style.display = 'none';
            }

            if (!modelState[model].started) {
                disableUI();
                startInterview(model);
            } else {
                enableUI();
            }
        }

        /* ── Progress ── */
        function updateProgress(data, save = true) {
            if (!data?.progress) return;
            const {
                progress_percentage,
                main_questions_answered,
                total_questions
            } = data.progress;
            if (save) modelState[currentModel].progress = data;
            progressWrap.style.display = 'block';
            requestAnimationFrame(() => {
                progressFillTop.style.width = progress_percentage + '%';
                progressPct.textContent = progress_percentage + '%';
                progressSub.textContent = `${main_questions_answered} / ${total_questions} pertanyaan`;
            });
        }

        /* ── UI ── */
        function enableUI() {
            input.disabled = false;
            sendBtn.disabled = false;
            inputBar.classList.remove('disabled');
            disableChatBlocker();
        }

        function disableUI() {
            input.disabled = true;
            sendBtn.disabled = true;
            inputBar.classList.add('disabled');
        }

        function showNotification(message, duration = 3000) {
            notification.textContent = message;
            notification.classList.remove('opacity-0');
            notification.classList.add('opacity-100');
            setTimeout(() => {
                notification.classList.remove('opacity-100');
                notification.classList.add('opacity-0');
            }, duration);
        }

        /* ── Bubbles ── */
        function appendBubble(text, from = 'user', isFollowup = false) {
            const place = document.getElementById('placeholder');
            if (place) place.remove();

            const wrapper = document.createElement('div');

            if (from === 'user') {
                wrapper.className = 'flex justify-end';
                const bubble = document.createElement('div');
                bubble.className = 'bubble-user';
                bubble.textContent = text;
                wrapper.appendChild(bubble);
            } else {
                wrapper.className = 'interviewer-row';
                const bubble = document.createElement('div');
                bubble.className = 'bubble-interviewer' + (isFollowup ? ' is-followup' : '');

                if (isFollowup) {
                    const fubadge = document.createElement('div');
                    fubadge.className = 'followup-badge';
                    fubadge.innerHTML =
                        `<svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 10 20 15 15 20"/><path d="M4 4v7a4 4 0 004 4h12"/></svg> Pertanyaan Lanjutan`;
                    bubble.appendChild(fubadge);
                    bubble.appendChild(document.createElement('br'));
                }

                const textSpan = document.createElement('span');
                textSpan.className = 'iv-text';
                bubble.appendChild(textSpan);
                wrapper.appendChild(bubble);
                container.appendChild(wrapper);
                container.scrollTop = container.scrollHeight;
                typewriterReveal(textSpan, text);
                return bubble;
            }

            container.appendChild(wrapper);
            container.scrollTop = container.scrollHeight;
            return wrapper.firstChild;
        }

        function typewriterReveal(el, text, speed = 18) {
            let i = 0;
            el.textContent = '';
            const tick = () => {
                if (i < text.length) {
                    el.textContent += text[i++];
                    container.scrollTop = container.scrollHeight;
                    setTimeout(tick, speed);
                }
            };
            tick();
        }

        function appendLoadingBubble() {
            const place = document.getElementById('placeholder');
            if (place) place.remove();
            const wrapper = document.createElement('div');
            wrapper.className = 'interviewer-row';
            const bubble = document.createElement('div');
            bubble.className = 'typing-bubble';
            bubble.innerHTML = '<div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div>';
            wrapper.appendChild(bubble);
            container.appendChild(wrapper);
            container.scrollTop = container.scrollHeight;
            return wrapper;
        }

        /* ── Start interview ── */
        async function startInterview(model) {
            let json;
            try {
                const res = await fetch('http://localhost:5000/api/interview/start', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-API-Token': 'KhPIje3wWtQyHQY3itikx9hyt2PqOTUz0irZ2uUgQwBMGlvcxqmOWtgRjBt7QAJh'
                    },
                    body: JSON.stringify({
                        model
                    })
                });
                json = await res.json().catch(() => null);
            } catch (err) {
                console.error('Gagal memulai', model, err);
            }

            if (json && json.current_question) {
                modelState[model].started = true;
                modelState[model].progress = json;

                const questionText = typeof json.current_question === 'string' ?
                    json.current_question :
                    json.current_question.question || '';
                const qIndex = json.current_question?.index;
                const match = json.conversation?.find(c => c.index === qIndex);
                const isFollowup = match?.is_followup ?? false;

                if (currentModel === model) {
                    // Tab aktif — hapus layar pemuatan, render bubble langsung
                    const loadingScreen = document.getElementById('std-loading');
                    if (loadingScreen) loadingScreen.remove();
                    const place = document.getElementById('placeholder');
                    if (place) place.remove();

                    updateProgress(json);
                    appendBubble(questionText, 'interviewer', isFollowup);
                    modelState[model].html = container.innerHTML;
                    enableUI();
                } else {
                    // Latar belakang — bangun HTML ke node temp untuk pemulihan nanti
                    const temp = document.createElement('div');
                    const wrapper = document.createElement('div');
                    wrapper.className = 'interviewer-row';
                    const bubble = document.createElement('div');
                    bubble.className = 'bubble-interviewer';
                    const textSpan = document.createElement('span');
                    textSpan.className = 'iv-text';
                    textSpan.textContent = questionText;
                    bubble.appendChild(textSpan);
                    wrapper.appendChild(bubble);
                    temp.appendChild(wrapper);
                    modelState[model].html = temp.innerHTML;
                }
            } else {
                if (currentModel === model && !pendingSwitchToStd) {
                    enableUI();
                    showNotification('Tidak dapat terhubung ke server wawancara.', 5000);
                }
            }
        }

        /* ── Auto-start ── */
        window.addEventListener('DOMContentLoaded', async () => {
            await startInterview('rag');
            initOverlay.classList.add('hidden');
        });

        /* ── Send message ── */
        async function sendMessage() {
            if (!modelState[currentModel].started) {
                showNotification('Mohon tunggu hingga wawancara dimulai.');
                return;
            }
            const text = input.value.trim();
            if (!text) return;

            appendBubble(text, 'user');
            input.value = '';
            disableUI();

            const loadingRow = appendLoadingBubble();

            try {
                const res = await fetch('http://localhost:5000/api/interview/submit-answer', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-API-Token': 'KhPIje3wWtQyHQY3itikx9hyt2PqOTUz0irZ2uUgQwBMGlvcxqmOWtgRjBt7QAJh'
                    },
                    body: JSON.stringify({
                        answer: text,
                        model: currentModel,
                        is_rag: currentModel === 'rag'
                    })
                });
                if (!res.ok) throw new Error('network error');
                const data = await res.json().catch(() => null);

                console.log(data);
                updateProgress(data);

                if (data && data.interview_done && data.interview_completed) {
                    loadingRow.remove();
                    appendBubble(
                        'Wawancara telah selesai. Terima kasih atas waktu Anda! Membuka hasil Anda sekarang...',
                        'interviewer');
                    modelState[currentModel].html = container.innerHTML;
                    setTimeout(() => showResults(data), 1800);
                    return;
                }

                let reply = '',
                    isFollowup = false;
                if (data?.current_question) {
                    reply = typeof data.current_question === 'string' ? data.current_question : data.current_question
                        .question || '';
                    const qIndex = data.current_question?.index;
                    const match = data.conversation?.find(c => c.index === qIndex);
                    isFollowup = match?.is_followup ?? false;
                } else if (data?.reply) {
                    reply = data.reply;
                    isFollowup = data.is_followup || false;
                } else if (data?.message) {
                    reply = data.message;
                }

                loadingRow.remove();
                appendBubble(reply, 'interviewer', isFollowup);
                modelState[currentModel].html = container.innerHTML;
            } catch (err) {
                console.error(err);
                loadingRow.remove();
                appendBubble('Gagal menghubungi server.', 'interviewer');
            } finally {
                enableUI();
                input.focus();
            }
        }

        sendBtn.addEventListener('click', sendMessage);
        input.addEventListener('keydown', e => {
            if (e.key === 'Enter') sendMessage();
        });

        const chatBlocker = document.getElementById('chat-blocker');
        if (chatBlocker) chatBlocker.addEventListener('click', () => {
            if (!modelState[currentModel].started) showNotification('Mohon tunggu hingga wawancara dimulai.');
        });

        function disableChatBlocker() {
            if (chatBlocker) chatBlocker.style.display = 'none';
        }

        /* ── Results ── */
        function rpScoreClass(s) {
            if (s <= 0) return 'rp-score-0';
            if (s === 1) return 'rp-score-1';
            if (s === 2) return 'rp-score-2';
            if (s === 3) return 'rp-score-3';
            return 'rp-score-hi';
        }

        function rpScoreColor(s) {
            const p = s / 10;
            if (p <= 0.2) return '#f87171';
            if (p <= 0.4) return '#fb923c';
            if (p <= 0.6) return '#facc15';
            return '#34d399';
        }

        function showResults(data) {
            // Jika Sistem A baru selesai, mulai diam-diam Sistem B di latar belakang
            if (currentModel === 'rag' && !modelState['std'].started) {
                startInterview('std');
            }

            const panel = document.getElementById('results-panel'),
                body = document.getElementById('results-body'),
                metaLabel = document.getElementById('results-meta-label'),
                miniBarsCt = document.getElementById('mini-bars'),
                ringArc = document.getElementById('score-ring-arc'),
                ringNum = document.getElementById('score-ring-num');
            body.innerHTML = '';
            miniBarsCt.innerHTML = '';
            const feedbacks = data.interview_completed?.feedbacks || [],
                convo = data.conversation || [],
                withFb = convo.filter(c => c.feedback !== null);
            const scores = feedbacks.map(f => f.score ?? 0),
                avg = scores.length ? scores.reduce((a, b) => a + b, 0) / scores.length : 0,
                avgDisp = Math.round(avg * 10) / 10;
            ringNum.textContent = avgDisp;
            setTimeout(() => {
                ringArc.style.strokeDashoffset = 188.5 - (avgDisp / 10) * 188.5;
            }, 80);
            metaLabel.textContent = `${withFb.length} pertanyaan ditinjau · ${data.role} · ${data.level}`;
            scores.forEach((s, i) => {
                const bar = document.createElement('div');
                bar.className = 'mini-bar';
                bar.title = `P${i+1}: ${s}/10`;
                const fill = document.createElement('div');
                fill.className = 'mini-bar-fill';
                fill.style.background = rpScoreColor(s);
                fill.style.height = '0%';
                bar.appendChild(fill);
                miniBarsCt.appendChild(bar);
                setTimeout(() => {
                    fill.style.transition = `height 0.7s cubic-bezier(0.22,1,0.36,1) ${i*0.055}s`;
                    fill.style.height = `${Math.max(8,(s/10)*100)}%`;
                }, 200);
            });
            withFb.forEach((entry, idx) => {
                const fb = entry.feedback,
                    score = fb.score ?? 0,
                    pct = (score / 10 * 100).toFixed(0),
                    color = rpScoreColor(score),
                    isFollowup = entry.is_followup ?? false;
                const strength = fb.strengths?.trim() && fb.strengths !== 'None' ? fb.strengths : null,
                    weakness = fb.weaknesses?.trim() ? fb.weaknesses : null,
                    suggestion = fb.suggestions?.trim() ? fb.suggestions : null,
                    rawFb = fb.raw_feedback?.trim() ? fb.raw_feedback : null;
                const card = document.createElement('div');
                card.className = 'q-card';
                card.style.animationDelay = `${idx*0.045}s`;
                card.innerHTML =
                    `<div class="q-card-header"><span class="q-num-badge ${isFollowup?'followup':''}">${entry.question_number}${isFollowup?' ↪':''}</span><span class="q-preview">${entry.question}</span><span class="q-score-pill ${rpScoreClass(score)}">${score}/10</span><svg class="q-chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg></div><div class="q-card-body"><div class="q-card-inner"><div class="q-divider"></div><div class="qa-block"><div class="qa-label">Pertanyaan ${isFollowup?'<span style="color:#f0a050;margin-left:4px;font-size:0.58rem;">↪ lanjutan</span>':''}</div><div class="qa-question">${entry.question}</div></div><div class="qa-block"><div class="qa-label">Jawaban Anda</div><div class="qa-answer">"${entry.answer}"</div></div><div class="score-bar-wrap"><div class="score-bar-track"><div class="score-bar-fill" style="background:${color};" data-pct="${pct}"></div></div><div class="score-bar-val">${score} / 10</div></div><div class="fb-grid"><div class="fb-section"><div class="fb-section-label label-strengths"><span class="fb-dot"></span>Kelebihan</div><div class="fb-text ${!strength?'fb-empty':''}">${strength||'Tidak ada catatan'}</div></div><div class="fb-section"><div class="fb-section-label label-weaknesses"><span class="fb-dot"></span>Kelemahan</div><div class="fb-text ${!weakness?'fb-empty':''}">${weakness||'Tidak ada catatan'}</div></div><div class="fb-section fb-full"><div class="fb-section-label label-suggestions"><span class="fb-dot"></span>Saran</div><div class="fb-text ${!suggestion?'fb-empty':''}">${suggestion||'—'}</div></div><div class="fb-section fb-full"><div class="fb-section-label label-raw"><span class="fb-dot"></span>Umpan Balik Keseluruhan</div><div class="fb-text ${!rawFb?'fb-empty':''}">${rawFb||'—'}</div></div></div></div></div>`;
                card.querySelector('.q-card-header').addEventListener('click', () => {
                    const wasOpen = card.classList.contains('open');
                    document.querySelectorAll('.q-card.open').forEach(c => c.classList.remove('open'));
                    if (!wasOpen) {
                        card.classList.add('open');
                        const fill = card.querySelector('.score-bar-fill');
                        if (fill) setTimeout(() => {
                            fill.style.width = fill.dataset.pct + '%';
                        }, 30);
                    }
                });
                body.appendChild(card);
            });
            panel.classList.add('visible');
            document.getElementById('view-results-wrap').style.display = 'block';
            // Tampilkan tombol hasil di mobile
            const mobResultsBtn = document.getElementById('mob-results-btn');
            const mobResultsDivider = document.getElementById('mob-results-divider');
            if (mobResultsBtn) {
                mobResultsBtn.classList.add('visible');
                mobResultsBtn.className = 'mob-nav-btn active-results';
            }
            if (mobResultsDivider) mobResultsDivider.style.display = 'block';
        }

        let lastResultsData = null;

        function toggleResults() {
            const panel = document.getElementById('results-panel');
            const mobResultsBtn = document.getElementById('mob-results-btn');
            if (panel.classList.contains('visible')) {
                panel.classList.remove('visible');
                if (mobResultsBtn) mobResultsBtn.className = 'mob-nav-btn';
            } else {
                panel.classList.add('visible');
                if (mobResultsBtn) mobResultsBtn.className = 'mob-nav-btn active-results';
            }
        }

        function closeResultsAndSwitchStd() {
            if (currentModel === 'rag') {
                if (modelState['std'].started) {
                    setTimeout(() => switchModel('std'), 300);
                } else {
                    pendingSwitchToStd = true;
                    setTimeout(() => {
                        modelState['rag'].html = container.innerHTML;
                        currentModel = 'std';

                        document.getElementById('tab-rag').classList.remove('active');
                        document.getElementById('tab-std').classList.add('active');
                        syncMobileNav('std');
                        chatSection.classList.remove('rag-mode');
                        chatSection.classList.add('std-mode');
                        progressWrap.style.display = 'none';

                        showStdLoadingScreen();
                        disableUI();
                    }, 300);
                }
            }
        }

        function showStdLoadingScreen() {
            container.innerHTML = '';
            const div = document.createElement('div');
            div.id = 'std-loading';
            div.className = 'absolute inset-0 flex flex-col items-center justify-center gap-4';
            div.innerHTML = `
                <div class="std-load-ring"></div>
                <div class="std-load-label">Mempersiapkan Sistem B...</div>
                <div class="std-load-sub">Menyiapkan sesi wawancara berikutnya</div>`;
            container.appendChild(div);
        }

        let resultsDismissedOnce = false;

        function hideResultsPanel() {
            document.getElementById('results-panel').classList.remove('visible');
            const mobResultsBtn = document.getElementById('mob-results-btn');
            if (mobResultsBtn) mobResultsBtn.className = 'mob-nav-btn';
        }

        document.getElementById('close-results').addEventListener('click', () => {
            if (!resultsDismissedOnce) {
                resultsDismissedOnce = true;
                hideResultsPanel();
                closeResultsAndSwitchStd();
            } else {
                hideResultsPanel();
            }
        });
        document.getElementById('results-panel').addEventListener('click', e => {
            if (e.target === document.getElementById('results-panel')) {
                if (!resultsDismissedOnce) {
                    resultsDismissedOnce = true;
                    hideResultsPanel();
                    closeResultsAndSwitchStd();
                } else {
                    hideResultsPanel();
                }
            }
        });
    </script>
</x-template>
