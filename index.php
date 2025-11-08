<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>FireGuard IoT Solutions — Smart Fire, Smoke & Gas Detection</title>
	<script src="https://cdn.tailwindcss.com"></script>
	<style>
		@keyframes float {
			0%, 100% { transform: translateY(0px); }
			50% { transform: translateY(-20px); }
		}
		@keyframes pulse-glow {
			0%, 100% { box-shadow: 0 0 20px rgba(251, 191, 36, 0.3); }
			50% { box-shadow: 0 0 40px rgba(251, 191, 36, 0.6); }
		}
		@keyframes slide-up {
			from { opacity: 0; transform: translateY(30px); }
			to { opacity: 1; transform: translateY(0); }
		}
		.animate-float { animation: float 3s ease-in-out infinite; }
		.animate-pulse-glow { animation: pulse-glow 2s ease-in-out infinite; }
		.animate-slide-up { animation: slide-up 0.6s ease-out forwards; }
		.feature-card {
			transition: all 0.3s ease;
			background: linear-gradient(135deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.02) 100%);
		}
		.feature-card:hover {
			transform: translateY(-8px);
			background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
			box-shadow: 0 20px 40px rgba(0,0,0,0.3);
		}
		.gradient-text {
			background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 50%, #ef4444 100%);
			-webkit-background-clip: text;
			-webkit-text-fill-color: transparent;
			background-clip: text;
		}
		.glass-effect {
			background: rgba(255, 255, 255, 0.05);
			backdrop-filter: blur(10px);
			border: 1px solid rgba(255, 255, 255, 0.1);
		}
	</style>
</head>
<body class="antialiased bg-gradient-to-br from-slate-900 via-red-950 to-slate-900 text-slate-100 overflow-x-hidden">
	<!-- Animated background particles -->
	<div class="fixed inset-0 overflow-hidden pointer-events-none opacity-30">
		<div class="absolute top-20 left-10 w-2 h-2 bg-amber-500 rounded-full animate-float"></div>
		<div class="absolute top-40 right-20 w-3 h-3 bg-red-500 rounded-full animate-float" style="animation-delay: 0.5s;"></div>
		<div class="absolute bottom-32 left-1/4 w-2 h-2 bg-orange-500 rounded-full animate-float" style="animation-delay: 1s;"></div>
		<div class="absolute bottom-20 right-1/3 w-3 h-3 bg-amber-400 rounded-full animate-float" style="animation-delay: 1.5s;"></div>
	</div>

	<!-- Header -->
	<header class="relative max-w-7xl mx-auto p-6 flex items-center justify-between glass-effect rounded-b-2xl mx-4 md:mx-auto">
		<div class="flex items-center gap-3 group cursor-pointer">
			<div class="h-12 w-12 bg-gradient-to-br from-amber-400 to-red-500 rounded-xl flex items-center justify-center text-2xl animate-pulse-glow group-hover:scale-110 transition-transform">
				🔥
			</div>
			<div class="text-2xl font-bold gradient-text">FireGuard IoT</div>
		</div>
		<nav class="flex items-center gap-4">
			<a href="#features" class="hidden md:inline-block text-slate-300 hover:text-amber-400 transition-colors">Features</a>
			<a href="#contact" class="hidden md:inline-block text-slate-300 hover:text-amber-400 transition-colors">Contact</a>
			<a href="/fire-alert/public/login.php" class="px-6 py-2.5 rounded-lg bg-gradient-to-r from-amber-500 to-orange-600 text-slate-900 font-semibold hover:from-amber-400 hover:to-orange-500 transition-all hover:scale-105 shadow-lg">Login</a>
		</nav>
	</header>

	<main class="relative max-w-7xl mx-auto px-6">
		<!-- Hero Section -->
		<section class="grid md:grid-cols-2 gap-12 items-center py-20 md:py-32">
			<div class="space-y-6 animate-slide-up">
				<div class="inline-block px-4 py-2 bg-amber-500/20 border border-amber-500/30 rounded-full text-amber-400 text-sm font-medium">
					🚀 Next-Gen Safety Technology
				</div>
				<h1 class="text-5xl md:text-6xl font-extrabold leading-tight">
					Smart Fire, Smoke & Gas Detection for
					<span class="gradient-text"> Safer Spaces</span>
				</h1>
				<p class="text-xl text-slate-300 leading-relaxed">
					Real-time IoT platform with instant alerts, secure dashboards, and powerful analytics. Monitor multiple locations and respond to threats before they escalate.
				</p>
				<div class="flex flex-wrap gap-4 pt-4">
					<a href="/fire-alert/public/login.php" class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-amber-500 to-orange-600 text-slate-900 rounded-lg font-bold hover:from-amber-400 hover:to-orange-500 transition-all hover:scale-105 shadow-2xl">
						Get Started — Login
						<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
						</svg>
					</a>
					<a href="#contact" class="inline-flex items-center gap-2 px-8 py-4 glass-effect rounded-lg font-semibold hover:bg-white/10 transition-all">
						Contact Us
					</a>
				</div>
				
				<!-- Stats -->
				<div class="grid grid-cols-3 gap-6 pt-8">
					<div class="text-center">
						<div class="text-3xl font-bold gradient-text">99.9%</div>
						<div class="text-sm text-slate-400 mt-1">Uptime</div>
					</div>
					<div class="text-center">
						<div class="text-3xl font-bold gradient-text">&lt;2s</div>
						<div class="text-sm text-slate-400 mt-1">Alert Time</div>
					</div>
					<div class="text-center">
						<div class="text-3xl font-bold gradient-text">24/7</div>
						<div class="text-sm text-slate-400 mt-1">Monitoring</div>
					</div>
				</div>
			</div>

			<!-- Hero Visual -->
			<div class="relative animate-slide-up" style="animation-delay: 0.2s;">
				<div class="relative glass-effect p-8 rounded-3xl shadow-2xl">
					<div class="absolute inset-0 bg-gradient-to-br from-amber-500/10 to-red-500/10 rounded-3xl"></div>
					<div class="relative space-y-4">
						<div class="flex items-center justify-between p-4 bg-slate-800/50 rounded-xl border border-green-500/30">
							<div class="flex items-center gap-3">
								<div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
								<span class="font-medium">All Systems Normal</span>
							</div>
							<span class="text-green-400 text-sm">✓ Active</span>
						</div>
						
						<div class="grid grid-cols-2 gap-4">
							<div class="p-4 bg-slate-800/50 rounded-xl border border-slate-700/50">
								<div class="text-sm text-slate-400 mb-1">Fire Sensors</div>
								<div class="text-2xl font-bold">12 <span class="text-sm text-green-400">Online</span></div>
							</div>
							<div class="p-4 bg-slate-800/50 rounded-xl border border-slate-700/50">
								<div class="text-sm text-slate-400 mb-1">Smoke Sensors</div>
								<div class="text-2xl font-bold">8 <span class="text-sm text-green-400">Online</span></div>
							</div>
							<div class="p-4 bg-slate-800/50 rounded-xl border border-slate-700/50">
								<div class="text-sm text-slate-400 mb-1">Gas Sensors</div>
								<div class="text-2xl font-bold">15 <span class="text-sm text-green-400">Online</span></div>
							</div>
							<div class="p-4 bg-slate-800/50 rounded-xl border border-slate-700/50">
								<div class="text-sm text-slate-400 mb-1">Locations</div>
								<div class="text-2xl font-bold">5 <span class="text-sm text-blue-400">Sites</span></div>
							</div>
						</div>

						<div class="p-4 bg-amber-500/10 rounded-xl border border-amber-500/30">
							<div class="flex items-center gap-2 text-amber-400 font-medium mb-2">
								<span>⚠️</span> Recent Alert Log
							</div>
							<div class="text-sm text-slate-300 space-y-1">
								<div>• Maintenance check completed - Site A</div>
								<div>• Battery replaced - Sensor #24</div>
								<div>• System health: Excellent</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Features Section -->
		<section id="features" class="py-20">
			<div class="text-center mb-16 animate-slide-up">
				<h2 class="text-4xl md:text-5xl font-bold mb-4">Comprehensive <span class="gradient-text">Safety Features</span></h2>
				<p class="text-xl text-slate-400 max-w-2xl mx-auto">Everything you need to protect your spaces with cutting-edge IoT technology</p>
			</div>

			<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
				<div class="feature-card p-6 rounded-2xl border border-white/10">
					<div class="text-4xl mb-4">🔥</div>
					<h3 class="text-xl font-bold mb-2">Real-Time Alerts</h3>
					<p class="text-slate-400">Instant notifications for fire, smoke, and gas events via dashboard and email. Never miss a critical moment.</p>
				</div>

				<div class="feature-card p-6 rounded-2xl border border-white/10">
					<div class="text-4xl mb-4">📍</div>
					<h3 class="text-xl font-bold mb-2">Multi-Location Monitoring</h3>
					<p class="text-slate-400">Monitor sensors across all your sites from a single, secure dashboard with real-time status updates.</p>
				</div>

				<div class="feature-card p-6 rounded-2xl border border-white/10">
					<div class="text-4xl mb-4">🔒</div>
					<h3 class="text-xl font-bold mb-2">Secure & Role-Based</h3>
					<p class="text-slate-400">Admins and SuperAdmins get tailored access controls with enterprise-grade security.</p>
				</div>

				<div class="feature-card p-6 rounded-2xl border border-white/10">
					<div class="text-4xl mb-4">📧</div>
					<h3 class="text-xl font-bold mb-2">Email Notifications</h3>
					<p class="text-slate-400">Critical alerts sent to primary and backup contacts for rapid response and escalation.</p>
				</div>

				<div class="feature-card p-6 rounded-2xl border border-white/10">
					<div class="text-4xl mb-4">📊</div>
					<h3 class="text-xl font-bold mb-2">Analytics & Reports</h3>
					<p class="text-slate-400">Visualize sensor data, export detailed reports, and track system health over time.</p>
				</div>

				<div class="feature-card p-6 rounded-2xl border border-white/10">
					<div class="text-4xl mb-4">⚡</div>
					<h3 class="text-xl font-bold mb-2">Lightning Fast</h3>
					<p class="text-slate-400">Sub-2-second alert delivery with 99.9% uptime guarantee for mission-critical protection.</p>
				</div>
			</div>
		</section>

		<!-- CTA Section -->
		<section class="py-20">
			<div class="glass-effect p-12 rounded-3xl text-center space-y-6 relative overflow-hidden">
				<div class="absolute inset-0 bg-gradient-to-br from-amber-500/10 to-red-500/10"></div>
				<div class="relative">
					<h2 class="text-4xl font-bold mb-4">Ready to Secure Your Spaces?</h2>
					<p class="text-xl text-slate-300 mb-8 max-w-2xl mx-auto">Join hundreds of organizations trusting FireGuard IoT for their safety needs</p>
					<a href="/fire-alert/public/login.php" class="inline-flex items-center gap-2 px-10 py-5 bg-gradient-to-r from-amber-500 to-orange-600 text-slate-900 rounded-xl font-bold text-lg hover:from-amber-400 hover:to-orange-500 transition-all hover:scale-105 shadow-2xl">
						Start Monitoring Now
						<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
						</svg>
					</a>
				</div>
			</div>
		</section>

		<!-- Contact Section -->
		<section id="contact" class="py-20">
			<div class="glass-effect p-8 md:p-12 rounded-3xl">
				<h2 class="text-3xl font-bold mb-2">Get in Touch</h2>
				<p class="text-slate-400 mb-8">Have questions? We're here to help you protect what matters most.</p>
				
				<div class="grid md:grid-cols-2 gap-8">
					<form id="contactForm" class="space-y-4">
						<div>
							<label class="block text-sm font-medium text-slate-300 mb-2">Your Name</label>
							<input type="text" id="name" class="w-full p-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:border-amber-500 focus:outline-none transition-colors" placeholder="John Doe">
						</div>
						<div>
							<label class="block text-sm font-medium text-slate-300 mb-2">Your Email</label>
							<input type="email" id="email" class="w-full p-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:border-amber-500 focus:outline-none transition-colors" placeholder="you@example.com">
						</div>
						<div>
							<label class="block text-sm font-medium text-slate-300 mb-2">Your Message</label>
							<textarea id="message" class="w-full p-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:border-amber-500 focus:outline-none transition-colors" rows="5" placeholder="How can we help you?"></textarea>
						</div>
						<button type="button" id="sendBtn" class="w-full px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-600 text-slate-900 rounded-lg font-semibold hover:from-amber-400 hover:to-orange-500 transition-all hover:scale-105">
							Send Message
						</button>
						<div id="contactResult" class="text-sm text-center"></div>
					</form>

					<div class="space-y-6">
						<div class="p-6 bg-slate-800/50 rounded-xl border border-slate-700/50">
							<div class="flex items-center gap-3 mb-2">
								<span class="text-2xl">📧</span>
								<span class="font-semibold">Email</span>
							</div>
							<a href="mailto:info@fireguard-iot.com" class="text-amber-400 hover:text-amber-300">info@fireguard-iot.com</a>
						</div>

						<div class="p-6 bg-slate-800/50 rounded-xl border border-slate-700/50">
							<div class="flex items-center gap-3 mb-2">
								<span class="text-2xl">📞</span>
								<span class="font-semibold">Phone</span>
							</div>
							<a href="tel:+919876543210" class="text-amber-400 hover:text-amber-300">+91-98765-43210</a>
						</div>

						<div class="p-6 bg-slate-800/50 rounded-xl border border-slate-700/50">
							<div class="flex items-center gap-3 mb-2">
								<span class="text-2xl">🏠</span>
								<span class="font-semibold">Location</span>
							</div>
							<p class="text-slate-300">Inovus Labs IEDC<br>Kerala, India</p>
						</div>
					</div>
				</div>
			</div>
		</section>
	</main>

	<!-- Footer -->
	<footer class="mt-20 border-t border-white/10 py-12">
		<div class="max-w-7xl mx-auto px-6">
			<div class="flex flex-col md:flex-row justify-between items-center gap-4">
				<div class="flex items-center gap-3">
					<div class="h-10 w-10 bg-gradient-to-br from-amber-400 to-red-500 rounded-xl flex items-center justify-center text-xl">
						🔥
					</div>
					<div class="text-xl font-bold gradient-text">FireGuard IoT</div>
				</div>
				<div class="text-slate-400 text-center md:text-left">
					© 2025 FireGuard IoT Solutions. All rights reserved.
				</div>
				<div class="text-slate-400">
					Made with 💙 by <span class="text-amber-400">Inovus Labs IEDC</span>
				</div>
			</div>
		</div>
	</footer>

	<script>
		// Smooth scroll for anchor links
		document.querySelectorAll('a[href^="#"]').forEach(anchor => {
			anchor.addEventListener('click', function (e) {
				e.preventDefault();
				const target = document.querySelector(this.getAttribute('href'));
				if (target) {
					target.scrollIntoView({ behavior: 'smooth', block: 'start' });
				}
			});
		});

		// Contact form handler
		document.getElementById('sendBtn').addEventListener('click', function(){
			const name = document.getElementById('name').value.trim();
			const email = document.getElementById('email').value.trim();
			const msg = document.getElementById('message').value.trim();
			const resultDiv = document.getElementById('contactResult');
			
			if (!email || !msg){
				resultDiv.className = 'text-sm text-center text-red-400 mt-2';
				resultDiv.textContent = '⚠️ Please provide your email and a message.';
				return;
			}
			
			const subject = encodeURIComponent('Contact from ' + (name || email));
			const body = encodeURIComponent(msg + '\n\nFrom: ' + (name || '') + ' <' + email + '>');
			
			resultDiv.className = 'text-sm text-center text-green-400 mt-2';
			resultDiv.textContent = '✓ Opening your email client...';
			
			setTimeout(() => {
				window.location.href = 'mailto:info@fireguard-iot.com?subject=' + subject + '&body=' + body;
			}, 500);
		});

		// Intersection Observer for animations
		const observerOptions = {
			threshold: 0.1,
			rootMargin: '0px 0px -50px 0px'
		};

		const observer = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					entry.target.style.opacity = '1';
					entry.target.style.transform = 'translateY(0)';
				}
			});
		}, observerOptions);

		document.querySelectorAll('.feature-card').forEach((el, index) => {
			el.style.opacity = '0';
			el.style.transform = 'translateY(30px)';
			el.style.transition = `all 0.6s ease ${index * 0.1}s`;
			observer.observe(el);
		});
	</script>
</body>
</html>