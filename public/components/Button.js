export class Button extends HTMLElement {
    constructor() {
        super();
        this.attachShadow({ mode: "open" }); // everything is managed by this component
    }

    connectedCallback() {
        const icon = this.getAttribute("data-icon");
        const variant = this.getAttribute("data-variant");
        const type = this.getAttribute("type");

        this.shadowRoot.innerHTML = `
            <!-- Bootstrap Icons -->
            <link rel="stylesheet" href="/assets/bootstrap/icons/bootstrap-icons.min.css">
            <style>${css}</style>
            <button ${type ? `type=${type}` : ""} class="button">
                ${(icon && `<i class="bi bi-${icon}"></i>`) || ""}
                <slot></slot>
            </button>
        `;

        if (variant) {
            this.shadowRoot.querySelector(".button").classList.add(`variant-${variant}`);
        }

        // Ensure the button triggers the form submission correctly
        const button = this.shadowRoot.querySelector("button");
        button.addEventListener("click", (event) => {
            if (!type || type === "submit") {
                const form = this.closest("form"); // Find the closest form element
                if (form) {
                    event.preventDefault(); // Prevent default to ensure controlled behavior
                    form.requestSubmit(); // Trigger form submission correctly
                }
            }
        });
    }
}

const css = `
    .button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 16px;
        gap: 8px;

        background-color: #166df7;
        border-radius: 5px;
        color: #fff;
        border: none;
        outline: none;
        cursor: pointer;

        font-family: 'Lexend', sans-serif;
    }

    .variant-normal {
        background-color: #A2A4A5;
        color: #fff;
    }

    .variant-success {
        background-color: #3cba02;
        color: #fff;
    }

    .variant-danger {
        background-color: #dd050c;
        color: #fff;
    }
`;
