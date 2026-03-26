class SpecialHeader extends HTMLElement{
    connectedCallback () {
        this.innerHTML = `
                <nav>
                        <a href="Hotel.html">Home</a>
                        <a href= "rooms.html">Our rooms</a>
                        <a href="https://hunterr2.wordpress.com/sunbeeach-hotel/">Services</a>
                        <a href="booking.html">Booking</a>
                        <a href="feedback.html">Feedback</a>
                </nav>
            </div>
        `
    }
}
class SpecialFooter extends HTMLElement{
    connectedCallback () {
        this.innerHTML=`
        <div>
        <footer>
        <p>&copy; 2025 SUNBEEACH HOTEL. ALL RIGHTS RESERVED.</p>
        <p>JAZZ</p>
    </footer>
    </div>
        `
    }
}
customElements.define(`special-header`,SpecialHeader)
customElements.define(`special-footer`,SpecialFooter)