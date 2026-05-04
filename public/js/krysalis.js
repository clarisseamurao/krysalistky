console.log("Krysalis JS loaded");

/* =========================
   NAVBAR
========================= */
const navbar = document.getElementById("navbar");
const mobileMenu = document.getElementById("mobileMenu");
const navLinks = document.getElementById("navLinks");

window.addEventListener("scroll", () => {
    navbar?.classList.toggle("scrolled", window.scrollY > 40);
});

mobileMenu?.addEventListener("click", () => {
    navLinks?.classList.toggle("active");
});

/* =========================
   REVEAL ANIMATION
========================= */
const revealElements = document.querySelectorAll(".reveal");

function revealOnScroll() {
    revealElements.forEach((element) => {
        const elementTop = element.getBoundingClientRect().top;

        if (elementTop < window.innerHeight - 80) {
            element.classList.add("active");
        }
    });
}

window.addEventListener("scroll", revealOnScroll);
window.addEventListener("load", revealOnScroll);
revealOnScroll();

/* =========================
   HERO MOCKUP
========================= */
const mockup = document.querySelector(".mockup-shell");

if (mockup) {
    document.addEventListener("mousemove", (e) => {
        const x = (window.innerWidth / 2 - e.clientX) / 45;
        const y = (window.innerHeight / 2 - e.clientY) / 45;

        mockup.style.transform = `rotateY(${-x}deg) rotateX(${y}deg) translateY(-8px)`;
    });
}

const typingText = document.getElementById("typingText");

if (typingText) {
    const sentence = "Yes. I can answer questions, collect leads, and help customers book automatically.";
    let index = 0;

    function typeText() {
        typingText.textContent = sentence.slice(0, index);
        index++;

        if (index <= sentence.length) {
            setTimeout(typeText, 45);
        } else {
            setTimeout(() => {
                index = 0;
                typeText();
            }, 2500);
        }
    }

    typeText();
}

const leadMetric = document.getElementById("leadMetric");
const bookingMetric = document.getElementById("bookingMetric");

let leads = 38;
let bookings = 12;

setInterval(() => {
    leads += Math.floor(Math.random() * 3);
    bookings += Math.floor(Math.random() * 2);

    if (leadMetric) leadMetric.textContent = `+${leads}%`;
    if (bookingMetric) bookingMetric.textContent = bookings;
}, 2500);

/* =========================
   CHATBOT - KRYSALIS LEAD CAPTURE
========================= */
const chatToggle = document.getElementById("chatToggle");
const chatWindow = document.getElementById("chatWindow");
const closeChat = document.getElementById("closeChat");
const chatForm = document.getElementById("chatForm");
const chatInput = document.getElementById("chatInput");
const chatMessages = document.getElementById("chatMessages");

chatToggle?.addEventListener("click", () => {
    chatWindow?.classList.toggle("active");
});

closeChat?.addEventListener("click", () => {
    chatWindow?.classList.remove("active");
});

let leadState = {
    step: "idle",
    name: null,
    email: null,
    phone: null,
    meetingTime: null,
    projectNeed: null
};

function appendMessage(text, type) {
    const message = document.createElement("div");
    message.classList.add("message", type === "user" ? "user-message" : "bot-message");
    message.textContent = text;

    chatMessages.appendChild(message);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

async function submitLeadToLaravel() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    if (!csrfToken) {
        console.error("Missing CSRF token. Add this in <head>: <meta name='csrf-token' content='{{ csrf_token() }}'>");
        return false;
    }

    const payload = {
        name: leadState.name,
        email: leadState.email,
        business: "Krysalis Website Inquiry",
        message: `Phone: ${leadState.phone}, Preferred Meeting Time: ${leadState.meetingTime}, Project Need: ${leadState.projectNeed}`
    };

    console.log("Sending lead to Laravel:", payload);

    try {
        const response = await fetch("/lead", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
            },
            body: JSON.stringify(payload)
        });

        console.log("Laravel response status:", response.status);

        const data = await response.json();
        console.log("Laravel response data:", data);

        return response.ok;
    } catch (error) {
        console.error("Lead submission failed:", error);
        return false;
    }
}

async function getBotResponse(input) {
    const text = input.toLowerCase().trim();

    console.log("Current chatbot step:", leadState.step);
    console.log("User input:", input);
const positiveIntent = ["yes", "yeah", "sure", "ok", "okay", "interested", "let's", "schedule"];

if (
    leadState.step === "idle" &&
    positiveIntent.some(word => text.includes(word))
) {
    leadState.step = "name";
    return "Great. What is your full name?";
}
    if (leadState.step === "idle") {
        if (text.includes("price") || text.includes("pricing") || text.includes("how much") || text.includes("list") || text.includes("cost")) {
            leadState.step = "ask_interest";
            return "Krysalis packages usually range from $199 to $699+ depending on whether you need a landing page, booking system, AI assistant, or automation. Would you like to schedule a strategy call?";
        }

        if (
            text.includes("website") ||
            text.includes("service") ||
            text.includes("ai") ||
            text.includes("chatbot") ||
            text.includes("booking") ||
            text.includes("automation")
        ) {
            leadState.step = "ask_interest";
            return "Krysalis builds websites that capture inquiries, automate booking, answer questions, and help businesses get more leads. Would you like to schedule a strategy call?";
        }

        if (
            text.includes("schedule") ||
            text.includes("appointment") ||
            text.includes("meeting") ||
            text.includes("call")
        ) {
            leadState.step = "name";
            return "Great. I can collect your details so we can schedule a strategy call. What is your full name?";
        }

        return "I can help with Krysalis pricing, website services, AI assistants, booking systems, and automation. Ask about pricing or say you want to schedule a strategy call.";
    }

    

    if (leadState.step === "ask_interest") {
        if (text === "yes" || text.includes("yes") || text.includes("sure") || text.includes("interested")) {
            leadState.step = "name";
            return "Great. What is your full name?";
        }

        return "No problem. You can ask about pricing, website services, AI assistants, booking systems, or automation.";
    }

    if (leadState.step === "name") {
        leadState.name = input.trim();
        leadState.step = "email";
        return `Thanks, ${leadState.name}. What is your email address?`;
    }

    if (leadState.step === "email") {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(input.trim())) {
            return "Please enter a valid email address.";
        }

        leadState.email = input.trim();
        leadState.step = "phone";
        return "Got it. What is your contact number?";
    }

    if (leadState.step === "phone") {
        if (!/\d{7,}/.test(text)) {
            return "Please enter a valid contact number.";
        }

        leadState.phone = input.trim();
        leadState.step = "meetingTime";
        return "What day and time would you prefer for the meeting?";
    }

    if (leadState.step === "meetingTime") {
        leadState.meetingTime = input.trim();
        leadState.step = "projectNeed";
        return "Last question: what do you need help with? Example: website redesign, booking system, AI chatbot, automation, or full website build.";
    }

    if (leadState.step === "projectNeed") {
        leadState.projectNeed = input.trim();

        const saved = await submitLeadToLaravel();

        leadState.step = "completed";

        if (!saved) {
            return "Your details were collected, but there was a problem sending them. Please try again or use the Book Call button.";
        }

        return `Thanks, ${leadState.name}. Your request has been received.

Email: ${leadState.email}
Contact Number: ${leadState.phone}
Preferred Meeting Time: ${leadState.meetingTime}
Project Need: ${leadState.projectNeed}

We will contact you soon to confirm the meeting.`;
    }

    if (leadState.step === "completed") {
        return "Your request was already received. We will contact you soon. If you want to send another request, please refresh the page.";
    }
}

chatForm?.addEventListener("submit", async (event) => {
    event.preventDefault();

    const userText = chatInput.value.trim();

    if (!userText) return;

    appendMessage(userText, "user");
    chatInput.value = "";

    appendMessage("Typing...", "bot");

    const reply = await getBotResponse(userText);

    chatMessages.lastChild.remove();
    appendMessage(reply, "bot");
});

/* =========================
   CLICKABLE DEMO FLOW
========================= */
const restaurantDemoSteps = document.querySelectorAll(".demo-step");
const demoPanels = document.querySelectorAll(".demo-panel");
const nextDemoStep = document.getElementById("nextDemoStep");

const demoInsightLabel = document.getElementById("demoInsightLabel");
const demoInsightTitle = document.getElementById("demoInsightTitle");
const demoInsightText = document.getElementById("demoInsightText");
const demoBookings = document.getElementById("demoBookings");
const demoTime = document.getElementById("demoTime");

let currentDemoStep = 1;

const restaurantDemoCopy = {
    1: {
        label: "Step 01",
        title: "Visitor asks about your service",
        text: "Instead of making visitors search or wait for a reply, the assistant starts the conversation immediately.",
        bookings: "1",
        time: "0 min"
    },
    2: {
        label: "Step 02",
        title: "AI qualifies the lead",
        text: "The assistant answers pricing or service questions, then guides interested visitors toward a strategy call.",
        bookings: "1",
        time: "0 min"
    },
    3: {
        label: "Step 03",
        title: "Contact details are collected",
        text: "The system captures name, email, phone number, preferred meeting time, and project need.",
        bookings: "1",
        time: "0 min"
    },
    4: {
        label: "Step 04",
        title: "Lead is sent to your inbox",
        text: "You receive the inquiry by email, then you personally follow up to confirm the appointment.",
        bookings: "1",
        time: "0 min"
    }
};

function showRestaurantDemoStep(step) {
    currentDemoStep = Number(step);

    restaurantDemoSteps.forEach((button) => {
        button.classList.toggle("active", Number(button.dataset.step) === currentDemoStep);
    });

    demoPanels.forEach((panel, index) => {
        panel.classList.toggle("active", index + 1 === currentDemoStep);
    });

    const copy = restaurantDemoCopy[currentDemoStep];

    if (demoInsightLabel) demoInsightLabel.textContent = copy.label;
    if (demoInsightTitle) demoInsightTitle.textContent = copy.title;
    if (demoInsightText) demoInsightText.textContent = copy.text;
    if (demoBookings) demoBookings.textContent = copy.bookings;
    if (demoTime) demoTime.textContent = copy.time;
}

restaurantDemoSteps.forEach((button) => {
    button.addEventListener("click", () => {
        showRestaurantDemoStep(button.dataset.step);
    });
});

nextDemoStep?.addEventListener("click", () => {
    const nextStep = currentDemoStep >= 4 ? 1 : currentDemoStep + 1;
    showRestaurantDemoStep(nextStep);
});
document.querySelectorAll('.faq-question').forEach(btn => {
    btn.addEventListener('click', () => {
        const item = btn.parentElement;

        item.classList.toggle('active');
    });
});