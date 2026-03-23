import { Table } from './components/Table.js'
import { Button } from './components/Button.js'
import { LinkButton } from './components/LinkButton.js'

customElements.define("styled-table", Table) // (tag name, Class that Represent it)
customElements.define("custom-button", Button)
customElements.define("custom-link", LinkButton)

// document.querySelectorAll("custom-button")?.forEach((button) => {
//     button.addEventListener('click', (event) => {
        
//     })
// })
