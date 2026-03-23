export class Table extends HTMLElement {
    headers = this.dataset.headers.split(",").map((header) => header.trim())

    constructor() {
        super()
        // custom html markup and protected DOM for this compoenent (won't be affected by external CSS)
        // this.attachShadow({ mode: "open" })
    }

    // This will run whenever the element is inside the page
    connectedCallback() {
        this.innerHTML = `
            <table>
                <thead>
                    <tr>
                        ${this.headers.map((header) => `<th>${header}</th>`).join("")}
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        `
    }

    /**
     * @param data {string[][]}
     */
    set data(data) {
        const tableBody = this.querySelector("tbody")
        const rows = data.map((rowData) => {
            const row = document.createElement("tr")
            const cells = rowData.map((cellData) => {
                const cell = document.createElement("td")
                cell.innerHTML = cellData
                return cell
            })
            row.append(...cells)
            return row
        })
        tableBody.innerHTML = ""
        tableBody.append(...rows)
        if (rows.length <= 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="${this.headers.length}" class="no-data">Il n'y a pas des stagiaires pour les afficher</td>
                </tr>
            `
        }
    }
}