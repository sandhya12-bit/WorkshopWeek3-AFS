const API = "https://jsonplaceholder.typicode.com";

// 1. Simple GET request
async function demoGet() {
    const response = await fetch(`${API}/posts/1`);
    const post = await response.json();
    console.log("1. GET:", post);
}

// 2. fetch does NOT throw an error on 404
async function demoStatus() {
    const response = await fetch(`${API}/posts/999999`);
    console.log("2. ok:", response.ok, "| status:", response.status);
}

// 3. Error handling with try/catch and response.ok
async function demoErrors(url) {
    try {
        const response = await fetch(url);
        if (!response.ok) {
            throw new Error("Server returned " + response.status);
        }
        const post = await response.json();
        console.log("3. Post found:", post.id);
    } catch (error) {
        console.log("3. Something went wrong:", error.message);
    }
}

// 4. POST request with JSON
async function demoPost() {
    const response = await fetch(`${API}/posts`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            title: "Hello",
            body: "My first post",
            userId: 1,
        }),
    });
    console.log("4. POST status:", response.status); // 201
    console.log("4. POST result:", await response.json());
}

// 5. Cancelling a request with AbortController
async function demoAbort() {
    const controller = new AbortController();
    const promise = fetch(`${API}/posts/1`, { signal: controller.signal });
    controller.abort(); // cancel straight away
    try {
        await promise;
    } catch (error) {
        console.log("5. Error name:", error.name); // AbortError
    }
}

async function demo() {
    await demoGet();
    await demoStatus();
    await demoErrors(`${API}/posts/1`);
    await demoErrors(`${API}/posts/9999`);
    await demoErrors("https://jsonplaceholder.typicode.invalid/posts/1");
    await demoPost();
    await demoAbort();
}

demo();