const requestPermission = () => {
    return new Promise(function(resolve, reject) {
        const permissionResult = Notification.requestPermission(function(result) {
            // Поддержка устаревшей версии с функцией обратного вызова.
            resolve(result);
        });

        if (permissionResult) {
            permissionResult.then(resolve, reject);
        }
    })
        .then(function(permissionResult) {
            if (permissionResult !== 'granted') {
                throw new Error('Permission not granted.');
            }
        });
};

const subscribeUserToPush = async () => {
    const serviceWorkerRegistration = await navigator.serviceWorker.register('/service-worker.js');
    const pushSubscription =
        await serviceWorkerRegistration.pushManager.subscribe({
            userVisibleOnly: true,
            //  fixme
            applicationServerKey: 'BKVJKPVEEU_dnIQpv5RQ_ptPXrIyPmKQFrNzn3Qpg-xQPj-2Mtr_YuM38dTC65q8we-qdOQKdXa996gCx0OdbvA',
        });

    const data = encodeURIComponent(JSON.stringify(pushSubscription.toJSON()));
    await axios.get('/cp/profile/subscribe?data=' + data);
}

(async function() {
    await requestPermission();
    await subscribeUserToPush();
})().then();
