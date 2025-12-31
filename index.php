<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>请使用浏览器访问</title>
    <link rel="stylesheet" href="https://cdn.c1i.cn/cache/cdnjs-cloudflare-com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'PingFang SC', 'Microsoft YaHei', sans-serif;
        }
        
        body {
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #1a1a1a;
        }
        
        .container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 500px;
            padding: 40px;
            text-align: center;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: #1976d2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
        }
        
        h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 16px;
            color: #1a1a1a;
        }
        
        p {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 24px;
            color: #666;
        }
        
        .browser-list {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 24px 0;
        }
        
        .browser-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .browser-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 8px;
            background: #f5f7fa;
            color: #1976d2;
        }
        
        .browser-name {
            font-size: 12px;
            color: #666;
        }
        
        .recommended {
            color: #2e7d32;
            font-weight: 600;
        }
        
        .not-recommended {
            color: #d32f2f;
        }
        
        .url-box {
            background: #f8f9fa;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 16px;
            margin: 20px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .url {
            font-size: 14px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            flex-grow: 1;
            color: #555;
        }
        
        .copy-btn {
            background: #1976d2;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 8px 16px;
            margin-left: 10px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .copy-btn:hover {
            background: #1565c0;
        }
        
        .status-check {
            margin: 24px 0;
            padding: 16px;
            border-radius: 12px;
            background: #f8f9fa;
        }
        
        .status-indicator {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 15px;
            margin-bottom: 12px;
        }
        
        .status-normal {
            background: #e8f5e9;
            color: #2e7d32;
        }
        
        .status-warning {
            background: #ffecb3;
            color: #f57c00;
        }
        
        .check-button {
            background: #1976d2;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 12px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .check-button:hover {
            background: #1565c0;
            transform: translateY(-2px);
        }
        
        .instructions {
            text-align: left;
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin: 24px 0;
        }
        
        .instruction-step {
            display: flex;
            margin-bottom: 16px;
            align-items: flex-start;
        }
        
        .instruction-step:last-child {
            margin-bottom: 0;
        }
        
        .step-number {
            background: #1976d2;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            flex-shrink: 0;
            font-size: 14px;
            font-weight: 600;
        }
        
        .step-content {
            flex: 1;
        }
        
        .tips {
            font-size: 14px;
            color: #757575;
            margin-top: 24px;
            line-height: 1.5;
        }

        @media (max-width: 600px) {
            .container {
                padding: 32px 24px;
            }
            
            h1 {
                font-size: 22px;
            }
            
            .browser-list {
                flex-wrap: wrap;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-external-link-alt"></i>
        </div>
        <h1>请使用浏览器访问</h1>
        <p>检测到您正在使用受限浏览器环境,部分页面无法正常显示</p>
        <h3>推荐使用的浏览器</h3>
        <div class="browser-list">
            <div class="browser-item">
                <div class="browser-icon">
                    <i class="fab fa-chrome"></i>
                </div>
                <div class="browser-name recommended">Chrome</div>
            </div>
            <div class="browser-item">
                <div class="browser-icon">
                    <i class="fab fa-safari"></i>
                </div>
                <div class="browser-name recommended">Safari</div>
            </div>
            <div class="browser-item">
                <div class="browser-icon">
                    <i class="fab fa-edge"></i>
                </div>
                <div class="browser-name recommended">Edge</div>
            </div>
            <div class="browser-item">
                <div class="browser-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="browser-name recommended">系统浏览器</div>
            </div>
        </div>
        
        <div class="instructions">
            <div class="instruction-step">
                <div class="step-number">1</div>
                <div class="step-content">点击右上角 <strong>···</strong> 或 <strong>⋮</strong> 菜单按钮</div>
            </div>
            <div class="instruction-step">
                <div class="step-number">2</div>
                <div class="step-content">选择 <strong>"在浏览器打开"</strong> 或 <strong>"复制链接"</strong></div>
            </div>
            <div class="instruction-step">
                <div class="step-number">3</div>
                <div class="step-content">在Chrome、Safari或Edge等推荐浏览器中粘贴打开</div>
            </div>
        </div>
        
        <div class="url-box">
            <div class="url" id="current-url">https://www.example.com</div>
            <button class="copy-btn" id="copy-btn">
                <i class="far fa-copy"></i> 复制
            </button>
        </div>
        <p class="tips">提示：QQ浏览器和微信/QQ内置浏览器存在功能限制，建议使用推荐浏览器获得完整体验</p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 显示当前URL
            document.getElementById('current-url').textContent = window.location.href;
            
            // 复制功能
            document.getElementById('copy-btn').addEventListener('click', function() {
                const url = window.location.href;
                navigator.clipboard.writeText(url).then(() => {
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-check"></i> 已复制';
                    setTimeout(() => {
                        this.innerHTML = originalText;
                    }, 2000);
                }).catch(err => {
                    // 降级方案
                    const textArea = document.createElement("textarea");
                    textArea.value = url;
                    document.body.appendChild(textArea);
                    textArea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textArea);
                    
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-check"></i> 已复制';
                    setTimeout(() => {
                        this.innerHTML = originalText;
                    }, 2000);
                });
            });
        });
    </script>
</body>
</html>
