<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#a9273b" />
    <title>{{ $invoice ? ($invoice->customer_name_snapshot ?: $invoice->customer->name).' - '.str_replace('/', '-', $invoice->invoice_no) : 'YeaTra Explore Invoice Generator' }}</title>
    <meta
      name="description"
      content="Create and print travel invoices with YeaTra Explore."
    />
    <link
      rel="canonical"
      href="https://yeatra-explore-invoice-generator.vercel.app/"
    />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="YeaTra Explore" />
    <meta
      property="og:url"
      content="https://yeatra-explore-invoice-generator.vercel.app/"
    />
    <meta
      property="og:title"
      content="YeaTra Explore | Travel Invoice Generator"
    />
    <meta
      property="og:description"
      content="Create and print travel invoices with YeaTra Explore."
    />
    <meta
      property="og:image"
      content="https://yeatra-explore-invoice-generator.vercel.app/og-image.png?v=2"
    />
    <meta
      property="og:image:secure_url"
      content="https://yeatra-explore-invoice-generator.vercel.app/og-image.png?v=2"
    />
    <meta property="og:image:type" content="image/png" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:alt" content="YeaTra Explore logo" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta
      name="twitter:title"
      content="YeaTra Explore | Travel Invoice Generator"
    />
    <meta
      name="twitter:description"
      content="Create and print travel invoices with YeaTra Explore."
    />
    <meta
      name="twitter:image"
      content="https://yeatra-explore-invoice-generator.vercel.app/og-image.png?v=2"
    />
    <link
      rel="icon"
      type="image/png"
      href="data:image/png;base64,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"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        color-scheme: light;
        --red: #a9273b;
        --red-dark: #812032;
        --pink: #f9e8eb;
        --pink-light: #fff8f9;
        --ink: #29252a;
        --muted: #716a70;
        --line: #ead9dc;
        --paper-shadow: 0 16px 48px rgba(66, 31, 39, 0.13);
        font-family:
          "Kantumruy Pro", "Noto Sans Khmer", "Khmer OS System",
          "Leelawadee UI", sans-serif;
        color: var(--ink);
        background: #f6f3f4;
      }

      * {
        box-sizing: border-box;
      }
      body {
        margin: 0;
        min-width: 320px;
      }
      button,
      input,
      textarea {
        font: inherit;
      }
      button {
        cursor: pointer;
      }

      .app-header {
        position: sticky;
        top: 0;
        z-index: 100;
        padding: 18px clamp(16px, 4vw, 48px);
        background: #fff;
        border-bottom: 1px solid var(--line);
        font-family:
          "Kantumruy Pro", "Noto Sans Khmer", "Khmer OS System",
          "Leelawadee UI", sans-serif;
        line-height: normal;
      }
      .app-header-brand {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto auto;
        align-items: center;
        gap: 12px;
      }
      .app-header-logo {
        flex: 0 0 auto;
        width: 76px;
        height: 48px;
        object-fit: contain;
      }
      .app-header-copy {
        min-width: 0;
      }
      .app-header-user {
        position: relative;
        grid-column: 4;
        grid-row: 1;
      }
      .app-header-user summary {
        list-style: none;
        cursor: pointer;
      }
      .app-header-user summary::-webkit-details-marker {
        display: none;
      }
      .app-header-user-toggle {
        display: grid;
        width: 40px;
        height: 40px;
        place-items: center;
        border: 1px solid var(--line);
        border-radius: 50%;
        color: var(--red-dark);
        background: var(--pink-light);
      }
      .app-header-user-toggle:hover,
      .app-header-user[open] .app-header-user-toggle {
        background: var(--pink);
      }
      .app-header-user-toggle:focus-visible {
        outline: 2px solid var(--red-dark);
        outline-offset: 2px;
      }
      .app-header-user-toggle svg {
        width: 20px;
        height: 20px;
        fill: none;
        stroke: currentColor;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-width: 1.8;
      }
      .app-header-user-menu {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        z-index: 50;
        width: 260px;
        max-width: calc(100vw - 32px);
        padding: 16px;
        border: 1px solid var(--line);
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 12px 32px rgba(66, 31, 39, 0.16);
      }
      .app-header-user-label {
        margin: 0 0 6px;
        color: var(--muted);
        font-size: 12px;
      }
      .app-header-user-name,
      .app-header-user-username {
        display: block;
        overflow-wrap: anywhere;
      }
      .app-header-user-name {
        color: var(--red-dark);
        font-size: 16px;
        font-weight: 700;
      }
      .app-header-user-username {
        margin-top: 2px;
        color: var(--muted);
        font-size: 13px;
      }
      .app-header-user-profile {
        display: inline-flex;
        margin-top: 14px;
        color: var(--red-dark);
        font-size: 14px;
        font-weight: 600;
        text-decoration: underline;
      }
      .app-header-user-logout-form {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid var(--line);
      }
      .app-header-user-logout {
        display: block;
        width: 100%;
        border: 0;
        padding: 8px 10px;
        border-radius: 8px;
        color: var(--red-dark);
        background: var(--pink-light);
        font: inherit;
        font-size: 14px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition: background-color 150ms ease;
      }
      .app-header-user-logout:hover {
        background: var(--pink);
      }
      .app-header-user-logout:focus-visible {
        outline: 2px solid var(--red-dark);
        outline-offset: 2px;
      }
      .app-header h1 {
        margin: 0;
        color: var(--red-dark);
        font-size: 20px;
        font-weight: 700;
      }
      .app-header p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 13px;
      }
      .app-header-nav {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 4px;
        grid-column: 3;
        grid-row: 1;
        width: fit-content;
        max-width: 100%;
        padding: 5px;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: var(--pink-light);
      }
      .app-header-nav a,
      .app-header-nav button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        border: 0;
        padding: 8px 12px;
        border-radius: 8px;
        color: var(--red-dark);
        background: transparent;
        font: inherit;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 150ms ease, color 150ms ease;
      }
      .app-header-nav a:hover,
      .app-header-nav button:hover,
      .app-header-nav a[aria-current="page"] {
        background: var(--pink);
      }
      .app-header-nav a:focus-visible,
      .app-header-nav button:focus-visible {
        outline: 2px solid var(--red-dark);
        outline-offset: 2px;
      }
      @media (max-width: 720px) {
        .app-header-brand {
          grid-template-columns: auto minmax(0, 1fr) auto;
        }
        .app-header-nav {
          grid-column: 1 / -1;
          grid-row: 2;
          justify-self: start;
        }
        .app-header-user {
          grid-column: 3;
          grid-row: 1;
        }
      }
      .invoice-toolbar {
        position: relative;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        max-width: 1680px;
        margin: 16px auto 0;
        padding: 0 clamp(16px, 3vw, 40px);
      }
      .server-error {
        margin: 0 0 14px;
        color: var(--red-dark);
        font-weight: 600;
      }

      .workspace {
        display: grid;
        grid-template-columns: minmax(320px, 420px) minmax(0, 1fr);
        gap: 24px;
        align-items: start;
        padding: 24px clamp(16px, 3vw, 40px) 40px;
        max-width: 1680px;
        margin: 0 auto;
      }
      .editor {
        position: sticky;
        top: 16px;
        max-height: calc(100vh - 32px);
        overflow: auto;
        padding: 20px;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(51, 35, 39, 0.06);
      }
      @if($invoice && ! $isEditing && !session()->has('status'))
        .workspace {
          grid-template-columns: minmax(0, 1fr);
        }
        .editor {
          display: none !important;
        }
        .preview-scroll {
          display: flex;
          justify-content: center;
        }
      @endif
      .editor-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
      }
      .editor-heading h2 {
        margin: 0;
        font-size: 18px;
      }
      .form-history-link {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 7px 10px;
        border: 1px solid var(--red);
        border-radius: 7px;
        color: #fff;
        background: var(--red);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
      }
      .form-history-link:hover {
        background: var(--red-dark);
      }
      .form-history-link:focus-visible {
        outline: 2px solid var(--red);
        outline-offset: 2px;
      }
      .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 13px 12px;
      }
      .invoice-fields {
        min-width: 0;
        margin: 0;
        padding: 0;
        border: 0;
      }
      .invoice-fields:disabled .field input,
      .invoice-fields:disabled .field textarea {
        opacity: 0.8;
      }
      .field {
        min-width: 0;
      }
      .field.full {
        grid-column: 1 / -1;
      }
      .field label {
        display: block;
        margin-bottom: 5px;
        color: #4a4247;
        font-size: 12px;
        font-weight: 600;
      }
      .field label span[aria-hidden="true"] {
        color: var(--red);
      }
      .field input,
      .field textarea {
        width: 100%;
        min-height: 39px;
        padding: 8px 10px;
        border: 1px solid #dcd1d4;
        border-radius: 7px;
        color: var(--ink);
        background: #fff;
        outline: none;
      }
      .field textarea {
        min-height: 132px;
        resize: vertical;
        line-height: 1.55;
      }
      .field input:focus,
      .field textarea:focus {
        border-color: var(--red);
        box-shadow: 0 0 0 3px #a9273b1a;
      }
      .field input[readonly] {
        background: #f7f4f5;
        color: #5e555a;
      }
      .field input[type="file"] {
        padding: 6px;
        font-size: 12px;
      }
      .field-hint {
        display: block;
        margin-top: 4px;
        color: var(--muted);
        font-size: 11px;
      }
      .button-secondary,
      .button-primary {
        min-height: 39px;
        padding: 8px 12px;
        border-radius: 7px;
        font-weight: 600;
        white-space: nowrap;
      }
      .button-secondary {
        border: 1px solid #ddc9ce;
        background: #fff;
        color: var(--red-dark);
      }
      .button-primary {
        border: 1px solid var(--red);
        background: var(--red);
        color: #fff;
      }
      .button-secondary:hover {
        background: var(--pink-light);
      }
      .button-primary:hover {
        background: var(--red-dark);
      }
      .form-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 18px;
      }
      .form-actions button {
        min-height: 44px;
      }
      .form-actions button:disabled {
        cursor: not-allowed;
        opacity: 0.6;
      }
      .error-message {
        display: none;
        margin: 0 0 14px;
        padding: 10px 12px;
        border: 1px solid #e6aeb8;
        border-radius: 7px;
        color: #842136;
        background: #fff2f4;
        font-size: 13px;
      }
      .error-message.visible {
        display: block;
      }

      .preview-area {
        min-width: 0;
      }
      .preview-label {
        margin: 0 0 10px;
        color: #655b60;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
      }
      .invoice-toolbar-label {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 210mm;
        max-width: calc(100vw - 20px);
        margin: 0;
        transform: translate(-50%, -50%);
        pointer-events: none;
      }
      .preview-scroll {
        overflow: auto;
        padding: 0 3px 20px;
      }
      .invoice-paper {
        position: relative;
        width: 100%;
        max-width: none;
        min-height: 297mm;
        margin: 0 auto;
        padding: 12mm 13mm 10mm;
        overflow: hidden;
        background: #fff;
        border: 1px solid #eee4e6;
        box-shadow: var(--paper-shadow);
        font-size: 15px;
        line-height: 1.45;
      }
      @if($invoice && ! $isEditing && !session()->has('status'))
        .invoice-paper {
          width: 210mm;
          max-width: 100%;
        }
      @endif
      .invoice-paper::before {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: var(--red);
        content: "";
      }
      .invoice-header {
        display: grid;
        grid-template-columns: 120px 1fr;
        gap: 12px;
        align-items: center;
        padding-bottom: 13px;
        border-bottom: 1px solid var(--line);
      }
      .logo-frame {
        display: grid;
        width: 116px;
        height: 98px;
        place-items: center;
        overflow: hidden;
        border: 1px dashed #d9b8bf;
        border-radius: 8px;
        color: #9c6570;
        background: var(--pink-light);
        text-align: center;
        font-size: 12px;
      }
      .logo-frame img {
        width: 100%;
        height: 100%;
        object-fit: contain;
      }
      .company-info {
        text-align: center;
      }
      .company-info h1 {
        margin: 0;
        color: var(--red-dark);
        font-size: 25px;
        font-weight: 700;
        line-height: 1.25;
      }
      .company-info .company-en {
        margin: 0 0 4px;
        color: var(--red-dark);
        font-size: 21px;
        font-weight: 700;
      }
      .company-info .company-address {
        margin: 0 auto;
        max-width: 620px;
        font-size: 12px;
        line-height: 1.5;
        font-weight: 700;
      }
      .company-info .company-phone {
        margin: 4px 0 0;
        font-size: 13px;
        font-weight: 600;
      }
      .invoice-title {
        margin: 14px 0 12px;
        color: var(--red);
        text-align: center;
        font-size: 28px;
        font-weight: 700;
        letter-spacing: 0.04em;
      }
      .invoice-meta {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 16px;
        margin-bottom: 16px;
      }
      .meta-card {
        padding: 10px 12px;
        border: 1px solid var(--line);
        border-radius: 6px;
      }
      .meta-card h2 {
        margin: 0 0 7px;
        color: var(--red-dark);
        font-size: 15px;
      }
      .meta-row {
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 8px;
        margin: 3px 0;
      }
      .meta-row strong {
        white-space: nowrap;
      }
      .meta-value {
        min-width: 0;
        overflow-wrap: anywhere;
      }
      .invoice-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
      }
      .invoice-table th,
      .invoice-table td {
        border: 1px solid var(--red);
        padding: 8px 7px;
      }
      .invoice-table th {
        color: #4d2630;
        background: var(--pink);
        text-align: center;
        font-size: 12px;
      }
      .invoice-table td {
        min-height: 44px;
        vertical-align: top;
      }
      .invoice-table .col-no {
        width: 8%;
      }
      .invoice-table .col-item {
        width: 42%;
      }
      .invoice-table .col-qty {
        width: 12%;
      }
      .invoice-table .col-price,
      .invoice-table .col-amount {
        width: 19%;
      }
      .invoice-table .numeric {
        text-align: right;
        white-space: nowrap;
      }
      .item-description {
        min-height: 38px;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
      }
      .lower-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 260px;
        gap: 18px;
        align-items: start;
        margin-top: 14px;
      }
      .policy-block h2,
      .payment-block h2 {
        margin: 0 0 6px;
        color: var(--red-dark);
        font-size: 14px;
      }
      .policy-text {
        min-height: 106px;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        font-size: 13px;
        line-height: 1.5;
      }
      .summary-box {
        border: 1px solid var(--red);
        border-radius: 6px;
        overflow: hidden;
      }
      .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        padding: 8px 9px;
        border-bottom: 1px solid #efd0d5;
      }
      .summary-row:last-child {
        border-bottom: 0;
      }
      .summary-row.total {
        color: var(--red-dark);
        background: var(--pink-light);
        font-weight: 700;
      }
      .summary-row.balance {
        color: #fff;
        background: var(--red);
        font-weight: 700;
      }
      .summary-row strong {
        white-space: nowrap;
      }
      .payment-block {
        margin-top: 12px;
      }
      .payment-block h2 {
        text-align: left;
      }
      .qr-frame {
        display: grid;
        --qr-frame-max-width: 125px;
        --qr-frame-max-height: 152px;
        width: var(--qr-frame-max-width);
        height: var(--qr-frame-max-height);
        margin: 6px 0 0;
        place-items: center;
        overflow: hidden;
        border: 1px dashed #d9b8bf;
        color: #9c6570;
        background: var(--pink-light);
        text-align: center;
        font-size: 11px;
        font-family: inherit;
        line-height: 1.4;
        padding: 0;
        cursor: crosshair;
      }
      .qr-frame:disabled {
        cursor: not-allowed;
        opacity: 0.75;
      }
      .qr-frame:not(:disabled) {
        border: 0;
        background: transparent;
        box-shadow: none;
      }
      .qr-frame:not(:disabled):hover {
        filter: brightness(0.98);
      }
      .qr-frame:focus-visible {
        outline: 2px solid var(--red);
        outline-offset: 3px;
      }
      .qr-zoom-hint {
        margin: 6px 0 0;
        color: var(--red-dark);
        font-size: 12px;
        font-weight: 600;
      }
      .qr-zoom-dialog {
        width: min(92vw, 620px);
        max-width: none;
        max-height: 92vh;
        margin: auto;
        padding: 18px;
        border: 1px solid var(--line);
        border-radius: 14px;
        color: var(--ink);
        background: #fff;
        box-shadow: 0 20px 70px #0005;
      }
      .qr-zoom-dialog::backdrop {
        background: #1d1418cc;
      }
      .save-success-dialog {
        width: min(92vw, 440px);
        max-width: none;
        margin: auto;
        padding: 0;
        border: 1px solid var(--line);
        border-radius: 14px;
        color: var(--ink);
        background: #fff;
        box-shadow: 0 20px 70px #0005;
      }
      .save-success-dialog::backdrop {
        background: #1d1418cc;
      }
      .save-success-content {
        padding: 24px;
        text-align: center;
      }
      .save-success-icon {
        display: grid;
        width: 48px;
        height: 48px;
        margin: 0 auto 12px;
        place-items: center;
        border-radius: 50%;
        color: #16794a;
        background: #e8f7ef;
      }
      .save-success-icon svg {
        width: 25px;
        height: 25px;
      }
      .save-success-content h2 {
        margin: 0;
        color: var(--red-dark);
        font-size: 20px;
      }
      .save-success-content p {
        margin: 8px 0 20px;
        color: var(--muted);
        font-size: 14px;
      }
      .save-success-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
      }
      .save-success-actions a,
      .save-success-actions button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 9px 14px;
        border-radius: 7px;
        font: inherit;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
      }
      .save-success-history {
        border: 1px solid var(--red);
        color: #fff;
        background: var(--red);
      }
      .save-success-history:hover {
        background: var(--red-dark);
      }
      .save-success-close {
        border: 1px solid var(--line);
        color: var(--red-dark);
        background: #fff;
      }
      .save-success-close:hover {
        background: var(--pink-light);
      }
      .qr-zoom-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
      }
      .qr-zoom-header h2 {
        margin: 0;
        color: var(--red-dark);
        font-size: 18px;
      }
      .qr-zoom-close {
        min-width: 40px;
        min-height: 40px;
        border: 1px solid var(--line);
        border-radius: 8px;
        color: var(--red-dark);
        background: #fff;
        font-size: 20px;
      }
      .qr-zoom-note {
        margin: 12px 0 0;
        color: var(--muted);
        text-align: center;
        font-size: 13px;
      }
      .qr-crop-stage {
        position: relative;
        display: block;
        width: fit-content;
        max-width: 100%;
        max-height: 60vh;
        margin: 0 auto;
        overflow: hidden;
        line-height: 0;
        background: #f3f0f1;
        touch-action: none;
        user-select: none;
      }
      .qr-crop-source {
        display: block;
        width: auto;
        height: auto;
        max-width: 100%;
        max-height: 60vh;
        object-fit: contain;
      }
      .qr-crop-selection {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 2px solid #fff;
        box-shadow: 0 0 0 9999px #0008;
        cursor: move;
        touch-action: none;
      }
      .qr-crop-handle {
        position: absolute;
        right: -2px;
        bottom: -2px;
        width: 24px;
        height: 24px;
        border: 2px solid #fff;
        border-radius: 50%;
        background: var(--red);
        cursor: nwse-resize;
        touch-action: none;
      }
      .qr-crop-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 14px;
      }
      .qr-crop-actions button {
        min-height: 40px;
        padding: 8px 12px;
        border-radius: 7px;
        font: inherit;
        font-weight: 600;
      }
      .qr-crop-reset {
        margin-right: auto;
        border: 1px solid #ddc9ce;
        color: var(--red-dark);
        background: #fff;
      }
      .qr-crop-cancel {
        border: 1px solid #ddc9ce;
        color: var(--ink);
        background: #fff;
      }
      .qr-crop-apply {
        border: 1px solid var(--red);
        color: #fff;
        background: var(--red);
      }
      .qr-frame img {
        width: 100%;
        height: 100%;
        object-fit: contain;
      }
      .signatures {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px;
        margin-top: 20px;
      }
      .signature-cell {
        min-height: 100px;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
      }
      .seller-signature-image {
        max-width: 280px;
        max-height: 100px;
        object-fit: contain;
        margin-bottom: 2px;
      }
      .signature-line {
        width: 95%;
        border-top: 1.5px solid #4d4549;
      }
      .signature-label {
        margin-top: 5px;
        text-align: center;
        font-size: 13px;
      }
      .invoice-footer {
        margin-top: 12px;
        padding-top: 9px;
        border-top: 1px solid var(--line);
        color: var(--red-dark);
        text-align: center;
        font-size: 15px;
        font-weight: 600;
      }

      @media (max-width: 900px) {
        .workspace {
          grid-template-columns: 1fr;
        }
        .editor {
          position: static;
          max-height: none;
        }
        .preview-scroll {
          display: flex;
          justify-content: center;
        }
        .invoice-paper {
          flex: 0 0 100%;
        }
      }
      @media (max-width: 560px) {
        .workspace {
          padding: 14px 10px 28px;
          gap: 18px;
        }
        .editor {
          padding: 15px;
        }
        .field label {
          font-size: 13px;
        }
        .field input,
        .field textarea {
          min-height: 44px;
        }
        .field input[type="file"] {
          padding: 8px;
        }
        .field-hint {
          font-size: 12px;
        }
        .button-secondary,
        .button-primary {
          min-height: 44px;
        }
        .form-actions button {
          min-height: 48px;
        }
        .invoice-paper {
          padding: 7mm 6mm 6mm;
          font-size: 12px;
        }
        .invoice-header {
          grid-template-columns: 82px 1fr;
          gap: 7px;
        }
        .logo-frame {
          width: 78px;
          height: 70px;
        }
        .company-info h1 {
          font-size: 20px;
        }
        .company-info .company-en {
          font-size: 14px;
        }
        .company-info .company-address {
          font-size: 10px;
        }
        .company-info .company-phone {
          font-size: 11px;
        }
        .invoice-title {
          font-size: 22px;
        }
        .invoice-meta {
          grid-template-columns: 1fr 1fr;
          gap: 7px;
        }
        .meta-card {
          padding: 7px;
        }
        .meta-row {
          grid-template-columns: 1fr;
          gap: 0;
        }
        .invoice-table th,
        .invoice-table td {
          padding: 5px 3px;
          font-size: 11px;
        }
        .invoice-table .numeric {
          white-space: normal;
          overflow-wrap: anywhere;
        }
        .lower-grid {
          grid-template-columns: minmax(0, 1fr) 145px;
          gap: 8px;
        }
        .summary-row {
          padding: 6px 5px;
          font-size: 12px;
        }
        .qr-frame {
          --qr-frame-max-width: 100px;
          --qr-frame-max-height: 121px;
        }
        .qr-zoom-dialog {
          width: 94vw;
          padding: 14px;
        }
        .qr-crop-actions {
          flex-wrap: wrap;
        }
        .signatures {
          gap: 12px;
        }
        .signature-label {
          font-size: 11px;
        }
      }
      @media (max-width: 360px) {
        .invoice-paper {
          padding: 5mm 4mm;
        }
        .invoice-table th,
        .invoice-table td {
          padding: 4px 2px;
          font-size: 10px;
        }
        .invoice-table .col-no {
          width: 11%;
        }
        .invoice-table .col-item {
          width: 41%;
        }
        .invoice-table .col-qty {
          width: 10%;
        }
        .invoice-table .numeric {
          white-space: normal;
          overflow-wrap: anywhere;
        }
        .lower-grid {
          grid-template-columns: minmax(0, 1fr) 128px;
          gap: 6px;
        }
      }
      @media print {
        @page {
          size: A4 portrait;
          margin: 0;
        }
        html,
        body {
          width: 210mm;
          height: 297mm;
          margin: 0;
          background: #fff;
        }
        .app-header,
        .invoice-toolbar,
        .editor,
        .preview-label,
        .save-success-dialog {
          display: none !important;
        }
        .workspace {
          display: block;
          max-width: none;
          margin: 0;
          padding: 0;
        }
        .preview-area,
        .preview-scroll {
          display: block;
          width: 210mm;
          margin: 0;
          padding: 0;
          overflow: visible;
        }
        .invoice-paper {
          width: 210mm;
          height: 297mm;
          min-height: 0;
          max-width: none;
          margin: 0;
          padding: 10mm 13mm 8mm;
          overflow: hidden;
          border: 0;
          box-shadow: none;
          font-size: 15px;
          -webkit-print-color-adjust: exact;
          print-color-adjust: exact;
        }
        .invoice-header {
          grid-template-columns: 120px 1fr;
          gap: 12px;
          padding-bottom: 10px;
        }
        .logo-frame {
          width: 116px;
          height: 98px;
        }
        .company-info h1 {
          font-size: 25px;
        }
        .company-info .company-en {
          font-size: 21px;
        }
        .company-info .company-address {
          font-size: 12px;
        }
        .company-info .company-phone {
          font-size: 13px;
        }
        .invoice-title {
          margin: 10px 0 8px;
          font-size: 28px;
        }
        .invoice-meta {
          grid-template-columns: 1.5fr 1fr;
          gap: 16px;
          margin-bottom: 12px;
        }
        .meta-card {
          padding: 8px 12px;
        }
        .meta-row {
          grid-template-columns: auto 1fr;
          gap: 8px;
        }
        .invoice-table th,
        .invoice-table td {
          padding: 6px 6px;
          font-size: 12px;
        }
        .lower-grid {
          grid-template-columns: minmax(0, 1fr) 260px;
          gap: 18px;
          margin-top: 10px;
        }
        .payment-block {
          margin-top: 8px;
        }
        .qr-frame {
          margin-top: 4px;
        }
        .signatures {
          margin-top: 14px;
        }
        .signature-cell {
          min-height: 82px;
        }
        .invoice-footer {
          margin-top: 8px;
          padding-top: 7px;
        }
        .summary-row {
          padding: 8px 9px;
          font-size: 15px;
        }
        .qr-frame {
          --qr-frame-max-width: 125px;
          --qr-frame-max-height: 152px;
        }
        .qr-zoom-dialog,
        .qr-zoom-hint {
          display: none !important;
        }
        .signatures {
          gap: 28px;
        }
        * {
          break-inside: avoid;
        }
      }
    </style>
  </head>
  <body>
    @include('layouts.navigation')

    @if($invoice)
      <div class="invoice-toolbar">
        @if (! $isEditing && !session()->has('status'))
          <p class="preview-label invoice-toolbar-label">A4 invoice preview</p>
        @endif
        <a class="button-secondary" id="back-to-history" href="{{ route('invoices.index') }}">Back</a>
        <a class="button-primary" id="print-invoice" href="#">Print / Save PDF</a>
      </div>
    @endif

    <main class="workspace">
      <section class="editor" aria-labelledby="form-heading">
        <div class="editor-heading">
          <h2 id="form-heading">{{ $isEditing ? 'Update Invoice' : 'Invoice details' }}</h2>
          <a class="form-history-link" href="{{ route('invoices.index') }}">
            Invoice History
          </a>
        </div>
        <p
          class="error-message @if ($errors->any()) visible @endif"
          id="form-error"
          role="alert"
          aria-live="polite"
        >@if ($errors->any()){{ $errors->first() }}@endif</p>
        <form
          id="invoice-form"
          action="{{ $isEditing ? route('invoices.update', $invoice) : route('invoices.store') }}"
          method="POST"
          enctype="multipart/form-data"
          novalidate
        >
          @csrf
          @if ($isEditing)
            @method('PATCH')
          @endif
          <fieldset class="invoice-fields" @disabled($invoice && ! $isEditing)>
          <div class="form-grid">
            <div class="field full">
              <label for="customer-name"
                >Customer Name <span aria-hidden="true">*</span></label
              >
              <input
                id="customer-name"
                name="customer_name"
                type="text"
                autocomplete="name"
                value="{{ old('customer_name', $invoice?->customer_name_snapshot ?? $invoice?->customer->name) }}"
                required
              />
            </div>
            <div class="field">
              <label for="phone">Phone (optional)</label>
              <input
                id="phone"
                name="phone"
                type="tel"
                autocomplete="tel"
                value="{{ old('phone', $invoice?->customer_phone_snapshot ?? $invoice?->customer->phone) }}"
              />
            </div>
            <div class="field">
              <label for="address"
                >Address <span aria-hidden="true">*</span></label
              >
              <input
                id="address"
                name="address"
                type="text"
                value="{{ old('address', $invoice?->customer_address_snapshot ?? $invoice?->customer->address ?? 'Phnom Penh') }}"
                required
              />
            </div>
            <div class="field">
              <label for="invoice-date"
                >Invoice Date <span aria-hidden="true">*</span></label
              >
              <input
                id="invoice-date"
                name="invoice_date"
                type="date"
                value="{{ old('invoice_date', $invoice?->invoice_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                required
              />
            </div>
            <div class="field">
              <label for="booking-date"
                >Booking Date <span aria-hidden="true">*</span></label
              >
              <input
                id="booking-date"
                name="trip_date"
                type="date"
                value="{{ old('trip_date', $invoice?->trip_date?->format('Y-m-d')) }}"
                required
              />
            </div>
            <div class="field full">
              <label for="item-description"
                >Item &amp; Description <span aria-hidden="true">*</span></label
              >
              <input
                id="item-description"
                name="items[0][description]"
                type="text"
                placeholder="Phnom Kulen 05.06 Dec 2026 (Private Group)"
                value="{{ old('items.0.description', $invoice?->items->first()?->description) }}"
                required
              />
            </div>
            <div class="field">
              <label for="qty"
                >Qty of Person <span aria-hidden="true">*</span></label
              >
              <input
                id="qty"
                name="items[0][qty]"
                type="number"
                min="1"
                step="1"
                inputmode="numeric"
                value="{{ old('items.0.qty', $invoice?->items->first()?->qty) }}"
                required
              />
            </div>
            <div class="field">
              <label for="unit-price"
                >Unit Price in USD <span aria-hidden="true">*</span></label
              >
              <input
                id="unit-price"
                name="items[0][unit_price]"
                type="number"
                min="0.01"
                step="0.01"
                inputmode="decimal"
                value="{{ old('items.0.unit_price', $invoice?->items->first()?->unit_price) }}"
                required
              />
            </div>
            <div class="field">
              <label for="amount">Amount (Qty × Unit Price)</label>
              <input
                id="amount"
                name="amount"
                type="text"
                readonly
                value="$ 0.00"
              />
            </div>
            <div class="field">
              <label for="deposit-input"
                >Deposit amount (USD) <span aria-hidden="true">*</span></label
              >
              <input
                id="deposit-input"
                name="deposit"
                type="number"
                min="0"
                step="0.01"
                inputmode="decimal"
                value="{{ old('deposit', $invoice?->deposit) }}"
                required
              />
              <span class="field-hint"
                >{{ $isEditing ? 'Enter the total deposit paid so far.' : 'Defaults to the total after discount; edit for a partial deposit.' }}</span
              >
            </div>
            <div class="field">
              <label for="total-input">Total Price (after discount)</label>
              <input
                id="total-input"
                name="total"
                type="text"
                readonly
                value="$ 0.00"
              />
            </div>
            <div class="field">
              <label for="balance-input">Balance Due</label>
              <input
                id="balance-input"
                name="balance"
                type="text"
                readonly
                value="$ 0.00"
              />
            </div>
            <div class="field">
              <label for="discount-input">Discount (%)</label>
              <input
                id="discount-input"
                name="discount_percent"
                type="number"
                min="0"
                max="100"
                step="0.01"
                inputmode="decimal"
                value="{{ old('discount_percent', $invoice?->discount_percent ?? '0.00') }}"
                aria-describedby="discount-hint"
              />
              <span class="field-hint" id="discount-hint"
                >Applied to the subtotal before deposit.</span
              >
            </div>
            <div class="field">
              <label for="discount-amount-input">Discount Amount</label>
              <input
                id="discount-amount-input"
                name="discountAmount"
                type="text"
                readonly
                value="$ 0.00"
              />
            </div>
            <div class="field full">
              <label for="invoice-number-input">Invoice No.</label>
              <input
                id="invoice-number-input"
                name="invoice_no"
                type="text"
                readonly
                placeholder="Generated when saved"
                value="{{ old('invoice_no', $invoice?->invoice_no) }}"
              />
            </div>
            <div class="field full">
              <label for="logo-upload">Company logo (optional)</label>
              <input id="logo-upload" name="logo_image" type="file" accept="image/*" />
            </div>
            <div class="field full">
              <label for="qr-upload">KHQR code image (optional)</label>
              <input id="qr-upload" name="khqr_image" type="file" accept="image/*" />
              <input id="khqr-crop-data" name="khqr_crop_data" type="hidden" />
              <span class="field-hint">
              The crop editor opens after upload. Click the preview later to
              adjust the crop again.
              </span>
            </div>
            <div class="field full">
              <label for="seller-signature-upload"
                >Seller signature image (optional)</label
              >
              <input
                id="seller-signature-upload"
                name="seller_signature_image"
                type="file"
                accept="image/*"
              />
            </div>
            <div class="field full">
              <label for="policy-input">Notes &amp; cancellation policy</label>
              <textarea id="policy-input" name="notes">{{ old('notes', $invoice?->notes ?? $defaultPolicy) }}</textarea
              >
            </div>
          </div>
          </fieldset>
          <div class="form-actions">
            <button class="button-primary" type="submit" name="submit_action" value="save" @disabled($invoice && ! $isEditing)>
              {{ $isEditing ? 'Update Invoice' : 'Save Invoice' }}
            </button>
            @if ($isEditing)
              <a class="button-secondary" href="{{ route('invoices.show', $invoice) }}">Cancel</a>
            @endif
            @unless ($invoice)
              <button class="button-secondary" type="submit" name="submit_action" value="print">
                Save as PDF
              </button>
              <button class="button-secondary" type="button" id="reset-form">
                Reset form
              </button>
            @endunless
          </div>
        </form>
      </section>

      <section class="preview-area" aria-label="Live invoice preview">
      @if (! $invoice || $isEditing || session()->has('status'))
        <p class="preview-label">A4 invoice preview</p>
      @endif
        <div class="preview-scroll">
          <article class="invoice-paper" id="invoice-paper">
            <header class="invoice-header">
              <div class="logo-frame" id="logo-frame">
                @if (!empty($settings['company_logo']))
                  <img src="{{ asset('storage/'.$settings['company_logo']) }}" alt="YeaTra Explore logo" />
                @else
                  <img src="{{ asset('og-image.png') }}" alt="YeaTra Explore logo" />
                @endif
              </div>
              <div class="company-info">
                
                <p class="company-en"><h1>យាត្រា អិចស៍ផ្ល / YeaTra Explore</h1></p>
                <p class="company-address">
                  អគារមជ្ឈមណ្ឌលអភិវឌ្ឍុរកិច្ច (BDC), ជាន់ទី៩, មហាវិថី OCIC,
                  សង្កាត់ជ្រោយចង្វារ, ខណ្ឌជ្រោយចង្វារ, រាជធានីភ្នំពេញ
                </p>
                <p class="company-phone"> លេខទូរស័ព្ទ | Phone:  +855979291750</p>
              </div>
            </header>
            <h2 class="invoice-title">វិក្កយបត្រ / INVOICE</h2>

            <section
              class="invoice-meta"
              aria-label="Customer and invoice information"
            >
              <div class="meta-card">
                <h2>ព័ត៌មានអតិថិជន / Customer</h2>
                <div class="meta-row">
                  <strong>ឈ្មោះ / Name</strong
                  ><span class="meta-value" id="preview-customer">—</span>
                </div>
                <div class="meta-row">
                  <strong>ទូរស័ព្ទ / Phone</strong
                  ><span class="meta-value" id="preview-phone">-</span>
                </div>
                <div class="meta-row">
                  <strong>អាសយដ្ឋាន / Address</strong
                  ><span class="meta-value" id="preview-address"
                    >Phnom Penh</span
                  >
                </div>
              </div>
              <div class="meta-card">
                <h2>ព័ត៌មានវិក្កយបត្រ / Invoice</h2>
                <div class="meta-row">
                  <strong>កាលបរិច្ឆេទ / Date</strong
                  ><span class="meta-value" id="preview-date">—</span>
                </div>
                <div class="meta-row">
                  <strong>លេខ / No.</strong
                  ><span class="meta-value" id="preview-invoice-number">—</span>
                </div>
                <div class="meta-row">
                  <strong>ថ្ងៃធ្វើដំណើរ / Trip Date</strong
                  ><span class="meta-value" id="preview-booking-date">—</span>
                </div>
              </div>
            </section>

            <table class="invoice-table">
              <thead>
                <tr>
                  <th class="col-no">ល.រ<br />No.</th>
                  <th class="col-item">
                    មុខទំនិញ និង ការពិពណ៌នា<br />Item &amp; Description
                  </th>
                  <th class="col-qty">ចំនួន<br />Qty</th>
                  <th class="col-price">តម្លៃឯកតា<br />Unit Price</th>
                  <th class="col-amount">ចំនួនទឹកប្រាក់<br />Amount</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="text-align: center">1</td>
                  <td>
                    <div class="item-description" id="preview-item">—</div>
                  </td>
                  <td class="numeric" id="preview-qty">—</td>
                  <td class="numeric" id="preview-unit-price">$ 0.00</td>
                  <td class="numeric" id="preview-amount">$ 0.00</td>
                </tr>
              </tbody>
            </table>

            <section class="lower-grid">
              <div>
                <div class="policy-block">
                  <h2>
                    កំណត់សម្គាល់ និង គោលការណ៍លុបចោល / Notes &amp; Cancellation
                    Policy
                  </h2>
                  <div class="policy-text" id="preview-policy"></div>
                </div>
                <div class="payment-block">
                  <h2>Customers can pay via KHQR below</h2>
                  <button
                    class="qr-frame"
                    id="qr-frame"
                    type="button"
                    aria-label="{{ !empty($settings['khqr_image']) ? 'Open KHQR crop editor' : 'Upload a KHQR image to enable cropping' }}"
                    @disabled(empty($settings['khqr_image']))
                  >
                    @if (!empty($settings['khqr_image']))
                      <img src="{{ asset('storage/'.$settings['khqr_image']) }}" alt="KHQR code" />
                    @else
                      <span>KHQR code</span>
                    @endif
                  </button>
                  <p class="qr-zoom-hint" id="qr-zoom-hint">
                    Upload a KHQR image to enable cropping.
                  </p>
                </div>
              </div>
              <div>
                <div class="summary-box">
                  <div class="summary-row">
                    <span>សរុបមុនបញ្ចុះតម្លៃ / Subtotal</span
                    ><strong id="preview-subtotal">$ 0.00</strong>
                  </div>
                  <div class="summary-row">
                    <span
                      >បញ្ចុះតម្លៃ / Discount (<span
                        id="preview-discount-rate"
                        >0</span
                      >%)</span
                    ><strong id="preview-discount">$ 0.00</strong>
                  </div>
                  <div class="summary-row total">
                    <span>សរុប / Total Price</span
                    ><strong id="preview-total">$ 0.00</strong>
                  </div>
                  <div class="summary-row">
                    <span>ប្រាក់កក់ / Deposit</span
                    ><strong id="preview-deposit">$ 0.00</strong>
                  </div>
                  <div class="summary-row balance">
                    <span>នៅសល់ / Balance Due</span
                    ><strong id="preview-balance">$ 0.00</strong>
                  </div>
                </div>
              </div>
            </section>

            <section class="signatures" aria-label="Signatures">
              <div class="signature-cell">
                <div class="signature-line"></div>
                <div class="signature-label">
                  Customer's Signature &amp; Name<br />ហត្ថលេខា និង ឈ្មោះអតិថិជន
                </div>
              </div>
              <div class="signature-cell">
                <img
                  class="seller-signature-image"
                  id="preview-seller-signature"
                  @if (!empty($settings['seller_signature_image']))
                    src="{{ asset('storage/'.$settings['seller_signature_image']) }}"
                  @endif
                  alt=""
                  @if (empty($settings['seller_signature_image'])) hidden @endif
                />
                <div class="signature-line"></div>
                <div class="signature-label">
                  Seller's Signature &amp; Name<br />ហត្ថលេខា និង ឈ្មោះអ្នកលក់
                </div>
              </div>
            </section>
            <footer class="invoice-footer">
              Thank you for support ! / សូមអរគុណចំពោះការគាំទ្រ !
            </footer>
          </article>
        </div>
      </section>
    </main>

    <dialog
      class="save-success-dialog"
      id="save-success-dialog"
      aria-labelledby="save-success-title"
      aria-describedby="save-success-message"
    >
      <div class="save-success-content">
        <span class="save-success-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="m5 12.5 4.5 4.5L19 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
          </svg>
        </span>
        <h2 id="save-success-title">{{ $isEditing ? 'Invoice updated successfully' : 'Invoice saved successfully' }}</h2>
        <p id="save-success-message"></p>
        <div class="save-success-actions">
          <a class="save-success-history" href="{{ route('invoices.index') }}">
            Go to Invoice History
          </a>
          <button class="save-success-close" id="close-save-success" type="button">
            Stay on this page
          </button>
        </div>
      </div>
    </dialog>

    <dialog
      class="qr-zoom-dialog"
      id="qr-zoom-dialog"
      aria-labelledby="qr-zoom-title"
    >
      <div class="qr-zoom-header">
        <h2 id="qr-zoom-title">Crop KHQR image</h2>
        <button
          class="qr-zoom-close"
          id="qr-zoom-close"
          type="button"
          aria-label="Close KHQR crop editor"
        >
          &times;
        </button>
      </div>
      <p class="qr-zoom-note">
        Drag inside the bright area to move the crop. Drag the red handle to
        resize it.
      </p>
      <div class="qr-crop-stage" id="qr-crop-stage">
        <img
          class="qr-crop-source"
          id="qr-crop-source"
          alt="KHQR source image to crop"
        />
        <div
          class="qr-crop-selection"
          id="qr-crop-selection"
          role="group"
          aria-label="KHQR crop selection"
        >
          <span class="qr-crop-handle" id="qr-crop-handle" aria-hidden="true"></span>
        </div>
      </div>
      <div class="qr-crop-actions">
        <button class="qr-crop-reset" id="qr-crop-reset" type="button">
          Full image
        </button>
        <button class="qr-crop-cancel" id="qr-crop-cancel" type="button">
          Cancel
        </button>
        <button class="qr-crop-apply" id="qr-crop-apply" type="button">
          Apply crop
        </button>
      </div>
    </dialog>

    <script>
      (() => {
        const byId = (id) => document.getElementById(id);
        const form = byId("invoice-form");
        const editingInvoice = @json($isEditing);
        const errorBox = byId("form-error");
        const saveSuccessDialog = byId("save-success-dialog");
        const saveSuccessMessage = byId("save-success-message");
        const customerName = byId("customer-name");
        const phone = byId("phone");
        const address = byId("address");
        const invoiceDate = byId("invoice-date");
        const bookingDate = byId("booking-date");
        const itemDescription = byId("item-description");
        const qty = byId("qty");
        const unitPrice = byId("unit-price");
        const amountInput = byId("amount");
        const depositInput = byId("deposit-input");
        const totalInput = byId("total-input");
        const balanceInput = byId("balance-input");
        const discountInput = byId("discount-input");
        const discountAmountInput = byId("discount-amount-input");
        const invoiceNumberInput = byId("invoice-number-input");
        const policyInput = byId("policy-input");
        const qrFrame = byId("qr-frame");
        const qrZoomDialog = byId("qr-zoom-dialog");
        const qrCropStage = byId("qr-crop-stage");
        const qrCropSource = byId("qr-crop-source");
        const qrCropSelection = byId("qr-crop-selection");
        const qrCropHandle = byId("qr-crop-handle");
        const formatter = new Intl.NumberFormat("en-US", {
          minimumFractionDigits: 2,
          maximumFractionDigits: 2,
        });
        const monthNames = [
          "Jan",
          "Feb",
          "Mar",
          "Apr",
          "May",
          "Jun",
          "Jul",
          "Aug",
          "Sep",
          "Oct",
          "Nov",
          "Dec",
        ];
        let depositWasEdited = @json($invoice !== null || old('deposit') !== null);
        let qrSourceImage = null;
        let qrCrop = { x: 0, y: 0, width: 1, height: 1 };
        let draftQrCrop = { ...qrCrop };
        let cropDrag = null;

        function formatDate(value) {
          if (!value) return "—";
          const parts = value.split("-").map(Number);
          if (parts.length !== 3 || !parts[0] || !parts[1] || !parts[2])
            return "—";
          return (
            String(parts[2]).padStart(2, "0") +
            "-" +
            monthNames[parts[1] - 1] +
            "-" +
            parts[0]
          );
        }

        function money(value) {
          return "$ " + formatter.format(Number.isFinite(value) ? value : 0);
        }

        function calculateDiscount(subtotal, percentage) {
          return (
            Math.round(
              (subtotal * (percentage / 100) + Number.EPSILON) * 100,
            ) / 100
          );
        }

        function updateAmounts() {
          const count = Number(qty.value);
          const price = Number(unitPrice.value);
          const subtotal =
            Number.isFinite(count * price) ? count * price : 0;
          const discountPercent = Number(discountInput.value) || 0;
          const discountAmount = calculateDiscount(
            subtotal,
            discountPercent,
          );
          const total = Math.max(0, subtotal - discountAmount);
          if (!depositWasEdited && qty.value && unitPrice.value)
            depositInput.value = total.toFixed(2);
          const deposit = Number(depositInput.value) || 0;
          amountInput.value = money(subtotal);
          discountAmountInput.value = money(discountAmount);
          totalInput.value = money(total);
          balanceInput.value = money(total - deposit);
          byId("preview-qty").textContent = qty.value || "—";
          byId("preview-unit-price").textContent = money(price);
          byId("preview-amount").textContent = money(subtotal);
          byId("preview-subtotal").textContent = money(subtotal);
          byId("preview-discount-rate").textContent =
            String(discountPercent);
          byId("preview-discount").textContent =
            discountAmount > 0
              ? "-" + money(discountAmount)
              : money(0);
          byId("preview-total").textContent = money(total);
          byId("preview-deposit").textContent = money(deposit);
          byId("preview-balance").textContent = money(total - deposit);
        }

        function updatePreview() {
          byId("preview-customer").textContent =
            customerName.value.trim() || "—";
          byId("preview-phone").textContent = phone.value.trim() || "-";
          byId("preview-address").textContent = address.value.trim() || "—";
          byId("preview-date").textContent = formatDate(invoiceDate.value);
          byId("preview-booking-date").textContent = formatDate(
            bookingDate.value,
          );
          byId("preview-invoice-number").textContent =
            invoiceNumberInput.value || "—";
          byId("preview-item").textContent =
            itemDescription.value.trim() || "—";
          byId("preview-policy").textContent = policyInput.value;
          updateAmounts();
        }

        function showError(message, target) {
          errorBox.textContent = message;
          errorBox.classList.add("visible");
          if (target) target.focus();
        }

        function clearError() {
          errorBox.textContent = "";
          errorBox.classList.remove("visible");
        }

        function validateForm() {
          const required = [
            [customerName, "Enter the customer's name."],
            [address, "Enter the customer's address."],
            [invoiceDate, "Choose an invoice date."],
            [bookingDate, "Choose a booking (trip) date."],
            [itemDescription, "Enter the item and trip description."],
            [qty, "Enter the number of people."],
            [unitPrice, "Enter the unit price in USD."],
            [depositInput, "Enter the deposit amount."],
          ];
          for (const [field, message] of required) {
            if (!field.value.trim()) {
              showError(message, field);
              return false;
            }
          }
          const people = Number(qty.value);
          if (!Number.isInteger(people) || people < 1) {
            showError(
              "Qty of Person must be a whole number greater than zero.",
              qty,
            );
            return false;
          }
          const price = Number(unitPrice.value);
          if (!Number.isFinite(price) || price <= 0) {
            showError(
              "Unit Price must be a valid amount greater than $ 0.00.",
              unitPrice,
            );
            return false;
          }
          const subtotal = people * price;
          if (!Number.isFinite(subtotal)) {
            showError(
              "The subtotal is too large to calculate. Check the quantity and unit price.",
              unitPrice,
            );
            return false;
          }
          const discountPercent =
            discountInput.value === "" ? 0 : Number(discountInput.value);
          if (
            discountInput.validity.badInput ||
            !Number.isFinite(discountPercent) ||
            discountPercent < 0 ||
            discountPercent > 100
          ) {
            showError(
              "Discount must be a percentage from 0% to 100%.",
              discountInput,
            );
            return false;
          }
          const deposit = Number(depositInput.value);
          const discountAmount = calculateDiscount(
            subtotal,
            discountPercent,
          );
          const total = Math.max(0, subtotal - discountAmount);
          if (!Number.isFinite(deposit) || deposit < 0) {
            showError(
              "Deposit must be a valid amount of $ 0.00 or more.",
              depositInput,
            );
            return false;
          }
          if (deposit > total + 0.000001) {
            showError(
              "Deposit cannot be greater than the total after discount.",
              depositInput,
            );
            return false;
          }
          return true;
        }

        function setQrZoomAvailability(hasImage) {
          qrFrame.disabled = !hasImage;
          qrFrame.setAttribute(
            "aria-label",
            hasImage
              ? "Open KHQR crop editor"
              : "Upload a KHQR image to enable cropping",
          );
          byId("qr-zoom-hint").textContent = hasImage
            ? "Click the KHQR code to adjust its crop."
            : "Upload a KHQR image to enable cropping.";
        }

        function fitQrFrameToImage(image) {
          const styles = getComputedStyle(qrFrame);
          const maxWidth = Number.parseFloat(
            styles.getPropertyValue("--qr-frame-max-width"),
          );
          const maxHeight = Number.parseFloat(
            styles.getPropertyValue("--qr-frame-max-height"),
          );
          if (!image.naturalWidth || !image.naturalHeight || !maxWidth || !maxHeight) {
            throw new Error("The KHQR crop dimensions are unavailable.");
          }
          const scale = Math.min(
            maxWidth / image.naturalWidth,
            maxHeight / image.naturalHeight,
          );
          qrFrame.style.width = image.naturalWidth * scale + "px";
          qrFrame.style.height = image.naturalHeight * scale + "px";
        }

        function initialQrCrop(image) {
          if (image.naturalHeight <= image.naturalWidth * 1.25) {
            return { x: 0, y: 0, width: 1, height: 1 };
          }
          return { x: 0.2, y: 0.3, width: 0.6, height: 0.47 };
        }

        function cropImageToDataUrl(image, crop) {
          const x = Math.round(crop.x * image.naturalWidth);
          const y = Math.round(crop.y * image.naturalHeight);
          const width = Math.max(1, Math.round(crop.width * image.naturalWidth));
          const height = Math.max(1, Math.round(crop.height * image.naturalHeight));
          const canvas = document.createElement("canvas");
          canvas.width = width;
          canvas.height = height;
          const context = canvas.getContext("2d");
          if (!context) {
            throw new Error("The KHQR crop could not be created.");
          }
          context.drawImage(image, x, y, width, height, 0, 0, width, height);
          return canvas.toDataURL("image/png");
        }

        function prepareQrImage(image) {
          qrCrop = initialQrCrop(image);
          return cropImageToDataUrl(image, qrCrop);
        }

        function updateCropSelection() {
          qrCropSelection.style.left = draftQrCrop.x * 100 + "%";
          qrCropSelection.style.top = draftQrCrop.y * 100 + "%";
          qrCropSelection.style.width = draftQrCrop.width * 100 + "%";
          qrCropSelection.style.height = draftQrCrop.height * 100 + "%";
        }

        function openQrCropEditor() {
          if (!qrSourceImage) return;
          draftQrCrop = { ...qrCrop };
          qrCropSource.onload = () => {
            updateCropSelection();
            qrZoomDialog.showModal();
          };
          qrCropSource.onerror = () => {
            showError("The KHQR image could not be opened for cropping.");
          };
          qrCropSource.src = qrSourceImage.src;
        }

        function clampCrop(value, min, max) {
          return Math.min(max, Math.max(min, value));
        }

        function setUploadedImage(
          inputId,
          targetId,
          placeholder,
          onImageReady,
          prepareImage,
        ) {
          const input = byId(inputId);
          input.addEventListener("change", () => {
            const file = input.files && input.files[0];
            const target = byId(targetId);
            if (!file) {
              target.replaceChildren(
                Object.assign(document.createElement("span"), {
                  textContent: placeholder,
                }),
              );
              if (onImageReady) onImageReady(null, null);
              return;
            }
            if (!file.type.startsWith("image/")) {
              input.value = "";
              showError(
                "Please choose an image file for " + placeholder + ".",
                input,
              );
              return;
            }
            const reader = new FileReader();
            reader.addEventListener("load", () => {
              const sourceImage = new Image();
              sourceImage.alt = placeholder;
              sourceImage.addEventListener("load", () => {
                try {
                  const preparedSource = prepareImage
                    ? prepareImage(sourceImage)
                    : null;
                  if (preparedSource) {
                    const preparedImage = new Image();
                    preparedImage.alt = placeholder;
                    preparedImage.addEventListener(
                      "load",
                      () => {
                        target.replaceChildren(preparedImage);
                        if (onImageReady) {
                          onImageReady(preparedImage, sourceImage);
                        }
                      },
                      { once: true },
                    );
                    preparedImage.addEventListener(
                      "error",
                      () =>
                        showError(
                          "The KHQR crop could not be displayed. Please choose another image.",
                          input,
                        ),
                      { once: true },
                    );
                    preparedImage.src = preparedSource;
                    return;
                  }
                  target.replaceChildren(sourceImage);
                  if (onImageReady) onImageReady(sourceImage, sourceImage);
                } catch (error) {
                  showError(error.message, input);
                }
              });
              sourceImage.addEventListener("error", () =>
                showError(
                  "The selected image could not be decoded. Please choose another file.",
                  input,
                ),
              );
              sourceImage.src = String(reader.result);
            });
            reader.addEventListener("error", () =>
              showError(
                "The selected image could not be read. Please choose another file.",
                input,
              ),
            );
            reader.readAsDataURL(file);
            clearError();
          });
        }

        qrFrame.addEventListener("click", openQrCropEditor);
        byId("qr-zoom-close").addEventListener("click", () =>
          qrZoomDialog.close(),
        );
        byId("qr-crop-cancel").addEventListener("click", () =>
          qrZoomDialog.close(),
        );
        byId("qr-crop-reset").addEventListener("click", () => {
          draftQrCrop = { x: 0, y: 0, width: 1, height: 1 };
          updateCropSelection();
        });
        byId("qr-crop-apply").addEventListener("click", () => {
          if (!qrSourceImage) return;
          try {
            const image = new Image();
            image.alt = "KHQR code";
            image.addEventListener(
              "load",
              () => {
                qrCrop = { ...draftQrCrop };
                byId("khqr-crop-data").value = cropImageToDataUrl(
                  qrSourceImage,
                  draftQrCrop,
                );
                fitQrFrameToImage(image);
                qrFrame.replaceChildren(image);
                setQrZoomAvailability(true);
                qrZoomDialog.close();
              },
              { once: true },
            );
            image.addEventListener(
              "error",
              () =>
                showError("The selected KHQR crop could not be displayed."),
              { once: true },
            );
            image.src = cropImageToDataUrl(qrSourceImage, draftQrCrop);
          } catch (error) {
            showError(error.message);
          }
        });

        qrCropSelection.addEventListener("pointerdown", (event) => {
          if (!qrSourceImage) return;
          const stageBounds = qrCropStage.getBoundingClientRect();
          cropDrag = {
            pointerId: event.pointerId,
            mode: event.target === qrCropHandle ? "resize" : "move",
            startX: event.clientX,
            startY: event.clientY,
            crop: { ...draftQrCrop },
            stageWidth: stageBounds.width,
            stageHeight: stageBounds.height,
          };
          qrCropSelection.setPointerCapture(event.pointerId);
          event.preventDefault();
        });
        qrCropSelection.addEventListener("pointermove", (event) => {
          if (!cropDrag || event.pointerId !== cropDrag.pointerId) return;
          const deltaX = (event.clientX - cropDrag.startX) / cropDrag.stageWidth;
          const deltaY = (event.clientY - cropDrag.startY) / cropDrag.stageHeight;
          if (cropDrag.mode === "move") {
            draftQrCrop.x = clampCrop(
              cropDrag.crop.x + deltaX,
              0,
              1 - cropDrag.crop.width,
            );
            draftQrCrop.y = clampCrop(
              cropDrag.crop.y + deltaY,
              0,
              1 - cropDrag.crop.height,
            );
          } else {
            draftQrCrop.width = clampCrop(
              cropDrag.crop.width + deltaX,
              0.05,
              1 - cropDrag.crop.x,
            );
            draftQrCrop.height = clampCrop(
              cropDrag.crop.height + deltaY,
              0.05,
              1 - cropDrag.crop.y,
            );
          }
          updateCropSelection();
        });
        qrCropSelection.addEventListener("pointerup", () => {
          cropDrag = null;
        });
        qrCropSelection.addEventListener("pointercancel", () => {
          cropDrag = null;
        });
        qrZoomDialog.addEventListener("click", (event) => {
          if (event.target === qrZoomDialog) qrZoomDialog.close();
        });
        qrZoomDialog.addEventListener("close", () => {
          qrCropSource.removeAttribute("src");
          cropDrag = null;
        });

        function setSignatureImage() {
          const input = byId("seller-signature-upload");
          input.addEventListener("change", () => {
            const image = byId("preview-seller-signature");
            const file = input.files && input.files[0];
            if (!file) {
              image.removeAttribute("src");
              image.hidden = true;
              return;
            }
            if (!file.type.startsWith("image/")) {
              input.value = "";
              showError(
                "Please choose an image file for the seller signature.",
                input,
              );
              return;
            }
            const reader = new FileReader();
            reader.addEventListener("load", () => {
              image.src = String(reader.result);
              image.hidden = false;
            });
            reader.addEventListener("error", () =>
              showError(
                "The selected signature image could not be read. Please choose another file.",
                input,
              ),
            );
            reader.readAsDataURL(file);
            clearError();
          });
        }

        form.addEventListener("input", (event) => {
          clearError();
          if (event.target === depositInput) depositWasEdited = true;
          updatePreview();
        });
        form.addEventListener("change", () => {
          updatePreview();
        });

        let isSubmitting = false;
        const submitButtons = Array.from(
          form.querySelectorAll('button[type="submit"]'),
        );
        function restoreSubmitButtons() {
          isSubmitting = false;
          submitButtons.forEach((button) => {
            button.disabled = false;
            button.textContent =
              button.value === "print"
                ? "Save as PDF"
                : editingInvoice
                  ? "Update Invoice"
                  : "Save Invoice";
          });
        }

        form.addEventListener("submit", async (event) => {
          event.preventDefault();
          clearError();
          updatePreview();
          if (!validateForm()) {
            return;
          }
          if (isSubmitting) {
            return;
          }

          isSubmitting = true;
          const submitter = event.submitter;
          const submitAction = submitter?.value === "print" ? "print" : "save";
          submitButtons.forEach((button) => {
            button.disabled = true;
          });
          if (submitter) {
            submitter.textContent = "Saving...";
          }

          const formData = new FormData(form);
          formData.set("submit_action", submitAction);
          let response;
          try {
            response = await fetch(form.action, {
              method: "POST",
              headers: { Accept: "application/json" },
              body: formData,
            });
          } catch (error) {
            console.error("Invoice save request failed:", error);
            restoreSubmitButtons();
            showError("Could not save the invoice. Check your connection and try again.");
            return;
          }

          let result;
          try {
            result = await response.json();
          } catch (error) {
            console.error("Invoice save response was not valid JSON:", error);
            restoreSubmitButtons();
            showError("The server returned an unexpected response. Please try again.");
            return;
          }

          if (!response.ok) {
            const validationError = result.errors
              ? Object.values(result.errors)
                  .flat()
                  .find((message) => typeof message === "string")
              : null;
            restoreSubmitButtons();
            showError(
              validationError ||
                result.message ||
                "The invoice could not be saved. Please review the form.",
            );
            return;
          }

          invoiceNumberInput.value = result.invoice_no;
          updatePreview();
          form.querySelector(".invoice-fields").disabled = true;

          const saveButton = form.querySelector(
            '[name="submit_action"][value="save"]',
          );
          saveButton.disabled = true;
          saveButton.textContent = editingInvoice ? "Update Invoice" : "Save Invoice";

          const pdfButton = form.querySelector(
            '[name="submit_action"][value="print"]',
          );
          if (pdfButton) {
            pdfButton.type = "button";
            pdfButton.removeAttribute("name");
            pdfButton.removeAttribute("value");
            pdfButton.disabled = false;
            pdfButton.textContent = "Print / Save PDF";
            pdfButton.addEventListener("click", () => window.print());
          }

          saveSuccessMessage.textContent = result.message;
          if (result.print) {
            saveSuccessDialog.addEventListener(
              "close",
              () => window.print(),
              { once: true },
            );
          }
          saveSuccessDialog.showModal();
        });

        const printInvoiceButton = byId("print-invoice");
        if (printInvoiceButton) {
          printInvoiceButton.addEventListener("click", (event) => {
            event.preventDefault();
            window.print();
          });
        }

        const resetButton = byId("reset-form");
        if (resetButton) {
          resetButton.addEventListener("click", () => {
            window.location.assign("{{ route('invoices.create') }}");
          });
        }
        byId("close-save-success").addEventListener("click", () => {
          saveSuccessDialog.close();
        });

        setUploadedImage("logo-upload", "logo-frame", "YeaTra Logo");
        setUploadedImage(
          "qr-upload",
          "qr-frame",
          "KHQR code",
          (image, sourceImage) => {
            qrSourceImage = sourceImage;
            if (!sourceImage) {
              byId("khqr-crop-data").value = "";
              qrCrop = { x: 0, y: 0, width: 1, height: 1 };
              draftQrCrop = { ...qrCrop };
              qrFrame.style.removeProperty("width");
              qrFrame.style.removeProperty("height");
            } else {
              byId("khqr-crop-data").value = image.src;
              fitQrFrameToImage(image);
            }
            setQrZoomAvailability(Boolean(image));
            if (image) openQrCropEditor();
          },
          prepareQrImage,
        );
        setSignatureImage();
        const storedQrImage = qrFrame.querySelector("img");
        if (storedQrImage) {
          qrSourceImage = storedQrImage;
          if (storedQrImage.complete) {
            fitQrFrameToImage(storedQrImage);
            setQrZoomAvailability(true);
          } else {
            storedQrImage.addEventListener("load", () => {
              fitQrFrameToImage(storedQrImage);
              setQrZoomAvailability(true);
            }, { once: true });
          }
        }
        updatePreview();
      })();
    </script>
    @if(session('status') && !request()->boolean('print'))
      <script>
        document.getElementById("save-success-message").textContent =
          @json(session('status'));
        document.getElementById("save-success-dialog").showModal();
      </script>
    @endif
    @if($invoice && request()->boolean('print'))
      <script>
        window.addEventListener("load", () => window.print(), { once: true });
      </script>
    @endif
  </body>
</html>
