<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <script>
        // XMLHttpRequest object is used to request data from a server
        // to send a request to the server, we use open() and send() methods
        xhttp.open("GET", "ajax_info.txt", true); // open(method, url, async) method = type of request get or post, url = server file location, async t/f
        // if async is true, js doesn't have to wait for the server response and can execute other scripts while waiting for it 
        xhttp.send();

        // GET VS POST
        // get is simpler and faster than post and can be used in most cases
        // post is always used when: a cached file is not an option, sending a large amount of data to server (post has no size limits), sending user input (which can contain unknown chars)

        // if you don't add the random you might get a cached result, so unique id is added to url
        xhttp.open("GET", "demo_get.asp?t=" + Math.random());
        xhttp.send();

        xhttp.open("POST", "ajax_test.asp");
        xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhttp.send("fname=Henry&lname=Ford");


    </script>
</body>
</html>