<script>
    (function () {
        if (window.GeoFlowWechatSync) {
            return;
        }

        const ASSETS_BASE = '/assets/wechatsync';
        let sdkLoadPromise = null;

        function ensureSdkLoaded() {
            if (typeof window.syncPost === 'function') {
                return Promise.resolve();
            }
            if (sdkLoadPromise) {
                return sdkLoadPromise;
            }

            sdkLoadPromise = new Promise(function (resolve, reject) {
                if (!document.querySelector('link[data-wechatsync-css]')) {
                    const link = document.createElement('link');
                    link.rel = 'stylesheet';
                    link.href = ASSETS_BASE + '/styles.css';
                    link.setAttribute('data-wechatsync-css', '1');
                    document.head.appendChild(link);
                }

                const existingScript = document.querySelector('script[data-wechatsync-js]');
                if (existingScript) {
                    existingScript.addEventListener('load', function () { resolve(); }, { once: true });
                    existingScript.addEventListener('error', function () { reject(new Error('Wechatsync SDK 加载失败')); }, { once: true });
                    return;
                }

                const script = document.createElement('script');
                script.src = ASSETS_BASE + '/main.js';
                script.async = true;
                script.setAttribute('data-wechatsync-js', '1');
                script.onload = function () {
                    if (typeof window.syncPost === 'function') {
                        resolve();
                    } else {
                        reject(new Error('未找到 window.syncPost 接口'));
                    }
                };
                script.onerror = function () {
                    sdkLoadPromise = null;
                    reject(new Error('Wechatsync SDK 脚本加载失败'));
                };
                document.body.appendChild(script);
            });

            return sdkLoadPromise;
        }

        function showToast(message, isError) {
            const existing = document.getElementById('geoflow-wechatsync-toast');
            if (existing) {
                existing.remove();
            }
            const toast = document.createElement('div');
            toast.id = 'geoflow-wechatsync-toast';
            toast.textContent = message;
            toast.style.cssText = [
                'position:fixed',
                'right:24px',
                'bottom:24px',
                'z-index:99999',
                'max-width:420px',
                'padding:12px 16px',
                'border-radius:8px',
                'font-size:13px',
                'line-height:1.5',
                'color:#ffffff',
                'box-shadow:0 10px 25px rgba(15,23,42,0.2)',
                'background:' + (isError ? '#dc2626' : '#0f172a'),
            ].join(';');
            document.body.appendChild(toast);
            window.setTimeout(function () {
                toast.remove();
            }, 4200);
        }

        function absolutizeHtmlImages(html) {
            const origin = window.location.origin.replace(/\/$/, '');
            return String(html || '').replace(/(<img\b[^>]*\bsrc=["'])(\/(?!\/)[^"']+)(["'])/gi, '$1' + origin + '$2$3');
        }

        function absolutizeMarkdownImages(markdown) {
            const origin = window.location.origin.replace(/\/$/, '');
            return String(markdown || '').replace(/(!\[[^\]]*\]\()(\/(?!\/)[^)\s]+)(\))/g, '$1' + origin + '$2$3');
        }

        function extractFirstImageUrl(html) {
            const match = String(html || '').match(/<img\b[^>]*\bsrc=["'](https?:\/\/[^"']+)["']/i);
            return match ? match[1] : '';
        }

        async function syncPayload(article) {
            const title = String(article?.title || '').trim();
            const content = absolutizeHtmlImages(article?.content || '');
            const markdown = absolutizeMarkdownImages(article?.markdown || '');
            if (!title || !content) {
                showToast('请先填写文章标题和正文后再同步。', true);
                return;
            }

            await ensureSdkLoaded();

            const desc = String(article?.desc || '').trim() || title;
            const thumb = String(article?.thumb || '').trim() || extractFirstImageUrl(content);

            window.syncPost({
                title: title,
                desc: desc,
                content: content,
                markdown: markdown,
                thumb: thumb,
            });

            if (!window.$syncer) {
                showToast('已打开同步框；若未显示已登录平台，请确认 Chrome 已启用「文章同步助手 (Wechatsync)」扩展。', false);
            }
        }

        async function syncArticleByUrl(payloadUrl, triggerButton) {
            if (!payloadUrl) {
                showToast('同步接口地址缺失。', true);
                return;
            }

            const prevDisabled = triggerButton ? triggerButton.disabled : false;
            if (triggerButton) {
                triggerButton.disabled = true;
                triggerButton.classList.add('opacity-50', 'cursor-wait');
            }

            try {
                const response = await fetch(payloadUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                const payload = await response.json().catch(function () {
                    return {};
                });
                if (!response.ok || !payload.content) {
                    throw new Error(payload.message || '获取文章同步内容失败');
                }
                await syncPayload(payload);
            } catch (error) {
                showToast(error.message || '调用文章同步助手失败', true);
            } finally {
                if (triggerButton) {
                    triggerButton.disabled = prevDisabled;
                    triggerButton.classList.remove('opacity-50', 'cursor-wait');
                }
            }
        }

        window.GeoFlowWechatSync = {
            syncPayload: syncPayload,
            syncArticleByUrl: syncArticleByUrl,
        };
    })();
</script>
