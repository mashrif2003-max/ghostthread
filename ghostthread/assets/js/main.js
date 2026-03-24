document.addEventListener("DOMContentLoaded", function() {

    const feedBtn = document.getElementById("feedBtn");
    const postBox = document.getElementById("post-box");
    const feed = document.getElementById("feed");
    const closeBtn = document.querySelector(".close-btn");
    const ghost = document.getElementById("ghostToggle");

    loadPosts();
    updateGhostCounter();

    setInterval(updateGhostCounter,10000);

    if(feed && postBox){
        feed.style.display = "block";
        postBox.style.display = "none";
    }

    if(feedBtn){
        feedBtn.textContent = "Post";
    }

    if(feedBtn){
        feedBtn.addEventListener("click",function(){

            if(feed.style.display === "block"){
                feed.style.display="none";
                postBox.style.display="block";
                feedBtn.textContent="Feed";
            }
            else{
                feed.style.display="block";
                postBox.style.display="none";
                feedBtn.textContent="Post";
            }

        });
    }

    if(ghost){
        ghost.addEventListener("click",function(){

            if(feed.style.display === "block"){
                feed.style.display="none";
                postBox.style.display="block";
                feedBtn.textContent="Feed";
            }
            else{
                feed.style.display="block";
                postBox.style.display="none";
                feedBtn.textContent="Post";
            }

        });
    }

    if(closeBtn){
        closeBtn.addEventListener("click",function(){
            postBox.style.display="none";
            feed.style.display="block";
            feedBtn.textContent="Post";
        });
    }

});



/* ---------- CREATE POST ---------- */

function submitPost(){

    const content = document.getElementById("newPost").value.trim();
    const whisperInput = document.getElementById("whisperMode");
    const whisper = whisperInput ? (whisperInput.checked ? 1 : 0) : 0;

    if(!content){
        alert("Write something!");
        return;
    }

    fetch("api/create_post.php",{
        method:"POST",
        headers:{ "Content-Type":"application/x-www-form-urlencoded" },
        body:"content="+encodeURIComponent(content)+"&whisper="+whisper
    })
    .then(()=> location.reload());

}



/* ---------- LIKE ---------- */

function likePost(postId){

    fetch("api/toggle_like.php",{
        method:"POST",
        headers:{ "Content-Type":"application/x-www-form-urlencoded" },
        body:"post_id="+postId
    })
    .then(()=> loadPosts());

}



/* ---------- COMMENT ---------- */

function addComment(postId){

    const input=document.getElementById("comment-"+postId);
    if(!input) return;

    const content=input.value.trim();
    if(!content) return;

    fetch("api/add_comment.php",{
        method:"POST",
        headers:{ "Content-Type":"application/x-www-form-urlencoded" },
        body:"post_id="+postId+"&content="+encodeURIComponent(content)
    })
    .then(()=>{
        input.value="";
        loadPosts();
    });

}



/* ---------- LOAD POSTS ---------- */

function loadPosts(){

    fetch("api/fetch_posts.php")
    .then(res=>res.json())
    .then(posts=>{

        const feed=document.getElementById("feed");
        if(!feed) return;

        feed.innerHTML="";

        posts.forEach(post=>{

            let heart = post.liked ? "❤️" : "🤍";

            let commentsHTML="";
            if(post.comments){
                post.comments.forEach(comment=>{
                    commentsHTML += `<div class="comment">💬 ${comment}</div>`;
                });
            }

            const postHTML = `
            <div class="post">

                <div class="ghost-name" style="color:${getGhostColor(post.ghost_name)}">
                    👻 ${post.ghost_name}
                </div>

                <p class="${post.whisper == 1 ? 'whisper' : ''}">
                    ${post.content}
                </p>

                <div class="votes">
                    <button onclick="votePost(${post.id},1)">▲</button>
                    <span class="score">${post.score}</span>
                    <button onclick="votePost(${post.id},-1)">▼</button>
                </div>

                <div class="reactions">

                    <span onclick="reactPost(${post.id},'❤️')">
                        ❤️ ${post.reactions?.['❤️'] || 0}
                    </span>

                    <span onclick="reactPost(${post.id},'😂')">
                        😂 ${post.reactions?.['😂'] || 0}
                    </span>

                    <span onclick="reactPost(${post.id},'👻')">
                        👻 ${post.reactions?.['👻'] || 0}
                    </span>

                </div>

                <hr>

                <div class="comments">
                    ${commentsHTML}
                </div>

                <input type="text" id="comment-${post.id}" placeholder="Write a comment anonymously...">

                <button onclick="addComment(${post.id})">
                    <i class="bi bi-send-fill"></i>
                </button>

            </div>
            `;

            feed.innerHTML += postHTML;

        });

    });

}



/* ---------- REACTION ---------- */

function reactPost(postId,reaction){

    fetch("api/toggle_reaction.php",{
        method:"POST",
        headers:{ "Content-Type":"application/x-www-form-urlencoded" },
        body:"post_id="+postId+"&reaction="+encodeURIComponent(reaction)
    })
    .then(()=> loadPosts());

}



/* ---------- VOTE ---------- */

function votePost(postId,vote){

    fetch("api/toggle_vote.php",{
        method:"POST",
        headers:{ "Content-Type":"application/x-www-form-urlencoded" },
        body:"post_id="+postId+"&vote="+vote
    })
    .then(()=> loadPosts());

}



/* ---------- GHOST COLOR ---------- */

function getGhostColor(name){

    const colors=[
        "#ff6b6b",
        "#6bc5ff",
        "#6bff95",
        "#c96bff",
        "#ffd36b",
        "#ff9ecf",
        "#6bffd9"
    ];

    let hash=0;

    for(let i=0;i<name.length;i++){
        hash=name.charCodeAt(i)+((hash<<5)-hash);
    }

    return colors[Math.abs(hash)%colors.length];
}



/* ---------- ONLINE GHOST COUNTER ---------- */

function updateGhostCounter(){

    fetch("api/online_ghosts.php")
    .then(res=>res.json())
    .then(data=>{

        const counter=document.getElementById("ghostCounter");

        if(counter){
            counter.textContent=`👻 ${data.ghosts} ghosts haunting this thread`;
        }

    });

}



/* ---------- AUTO REFRESH ---------- */

setInterval(function(){

    const feed=document.getElementById("feed");

    if(feed && feed.style.display==="block"){
        loadPosts();
    }

},60000);



/* ---------- WHISPER REVEAL ---------- */

document.addEventListener("click",function(e){

    if(e.target.classList.contains("whisper")){
        e.target.classList.toggle("revealed");
    }

});