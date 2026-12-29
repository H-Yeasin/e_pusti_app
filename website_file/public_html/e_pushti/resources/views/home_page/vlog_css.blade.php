<style>
    .card {
        position: relative;
    }

    .thumbnail-link {
        display: block;
        position: relative;
        overflow: hidden;
    }

    .thumbnail-container {
        position: relative;
    }

    .thumbnail-image {
        width: 100%;
        height: auto;
        transition: filter 0.3s;
    }

    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        opacity: 0;
        transition: opacity 0.3s;
    }

    .thumbnail-link:hover .overlay {
        opacity: 1;
    }

    .thumbnail-link:hover .play-button {
        display: block;
        transition: opacity 0.3s;
        opacity: 1;
    }

    .play-button {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1;
        color: white;
        opacity: 0;
    }

    h4 {
        color: rgb(44, 44, 44);
    }
</style>
