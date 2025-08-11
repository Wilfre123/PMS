
<?php
session_start();

if (empty($_SESSION['user'])) {
    echo '<script>
        alert("Access denied. Redirecting to login page.");
        window.location.href = ".../index.php";
    </script>';
    exit();
}
include '';
include '';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>
   <link rel="stylesheet" href="../../css/dashboard.css?v=<?=filemtime('../../css/dashboard.css')?>"> 

    <div id="pageContent">

<!-- Dashboard Content -->
<div class="dashboard-card">
    <button class="refresh-btn" onclick="refreshDashboard()" title="Refresh Dashboard">
        <svg fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
        </svg>
    </button>
    
    <h1 class="demo-title">Sales Dashboard</h1>
    <p class="dashboard-subtitle">Overview of your sales performance and key metrics</p>

    <div class="dashboard-container">
        <!-- Quick Stats Row -->
        <div class="quick-stats">
            <div class="quick-stat">
                <div class="quick-stat-value">98.5%</div>
                <div class="quick-stat-label">Uptime</div>
            </div>
            <div class="quick-stat">
                <div class="quick-stat-value">2.4s</div>
                <div class="quick-stat-label">Avg Response</div>
            </div>
            <div class="quick-stat">
                <div class="quick-stat-value">1.2K</div>
                <div class="quick-stat-label">Active Users</div>
            </div>
            <div class="quick-stat">
                <div class="quick-stat-value">45</div>
                <div class="quick-stat-label">Support Tickets</div>
            </div>
        </div>

        <!-- Metrics Row -->
        <div class="grid">
            <div class="col-span-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <div class="metric-header">
                            <div class="metric-title">
                                <svg class="metric-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zM14 6a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2h8zM6 8a2 2 0 012-2h2a2 2 0 012 2v0a2 2 0 01-2 2H8a2 2 0 01-2-2V8z"/>
                                </svg>
                                Total Revenue
                            </div>
                        </div>
                        <div class="metric-value">$24,580</div>
                        <div class="metric-change">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.414 14.586 7H12z" clip-rule="evenodd"/>
                            </svg>
                            12% from last month
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <div class="metric-header">
                            <div class="metric-title">
                                <svg class="metric-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zM8 6a2 2 0 114 0v1H8V6zm0 3a1 1 0 012 0 1 1 0 11-2 0z" clip-rule="evenodd"/>
                                </svg>
                                Total Orders
                            </div>
                        </div>
                        <div class="metric-value">148</div>
                        <div class="metric-change">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.414 14.586 7H12z" clip-rule="evenodd"/>
                            </svg>
                            8% from last month
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <div class="metric-header">
                            <div class="metric-title">
                                <svg class="metric-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                    <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z"/>
                                </svg>
                                Avg. Order Value
                            </div>
                        </div>
                        <div class="metric-value">$166.08</div>
                        <div class="metric-change">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.414 14.586 7H12z" clip-rule="evenodd"/>
                            </svg>
                            5% from last month
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <div class="metric-header">
                            <div class="metric-title">
                                <svg class="metric-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                                New Customers
                            </div>
                        </div>
                        <div class="metric-value">89</div>
                        <div class="metric-change negative">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 13a1 1 0 100 2h5a1 1 0 001-1V9a1 1 0 10-2 0v2.586l-4.293-4.293a1 1 0 00-1.414 0L8 9.586 3.707 5.293a1 1 0 00-1.414 1.414l5 5a1 1 0 001.414 0L11 9.414 14.586 13H12z" clip-rule="evenodd"/>
                            </svg>
                            2% from last month
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid">
            <div class="col-span-8">
                <div class="card">
                    <div class="card-header">
                        <h5>
                            <svg class="card-icon" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                            </svg>
                            Monthly Sales Performance
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="barChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-4">
                <div class="card">
                    <div class="card-header">
                        <h5>
                            <svg class="card-icon" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM4.332 8.027a6.012 6.012 0 011.912-2.706C6.512 5.73 6.974 6 7.5 6A1.5 1.5 0 019 7.5V8a2 2 0 004 0 2 2 0 011.523-1.943A5.977 5.977 0 0116 10c0 .34-.028.675-.083 1H15a2 2 0 00-2 2v2.197A5.973 5.973 0 0110 16v-2a2 2 0 00-2-2 2 2 0 01-2-2 2 2 0 00-1.668-1.973z" clip-rule="evenodd"/>
                            </svg>
                            Product Categories
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity and Recent Orders Row -->
        <div class="grid">
            <div class="col-span-6">
                <div class="card">
                    <div class="card-header">
                        <h5>
                            <svg class="card-icon" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                            Recent Activity
                        </h5>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="activity-feed">
                            <div class="activity-item">
                                <div class="activity-avatar">JD</div>
                                <div class="activity-content">
                                    <div class="activity-title">New order received</div>
                                    <div class="activity-description">Order #1234 for $156.99 from John Doe</div>
                                    <div class="activity-time">2 minutes ago</div>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-avatar">SM</div>
                                <div class="activity-content">
                                    <div class="activity-title">Inventory updated</div>
                                    <div class="activity-description">iPhone 14 Pro stock updated to 45 units</div>
                                    <div class="activity-time">15 minutes ago</div>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-avatar">AL</div>
                                <div class="activity-content">
                                    <div class="activity-title">Customer support ticket</div>
                                    <div class="activity-description">New ticket #789 - Product return request</div>
                                    <div class="activity-time">1 hour ago</div>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-avatar">MR</div>
                                <div class="activity-content">
                                    <div class="activity-title">Payment processed</div>
                                    <div class="activity-description">Payment of $299.99 processed successfully</div>
                                    <div class="activity-time">2 hours ago</div>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-avatar">KL</div>
                                <div class="activity-content">
                                    <div class="activity-title">New user registration</div>
                                    <div class="activity-description">Kate Lopez registered as new customer</div>
                                    <div class="activity-time">3 hours ago</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-6">
                <div class="card">
                    <div class="card-header">
                        <h5>
                            <svg class="card-icon" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                            </svg>
                            Recent Orders
                        </h5>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="activity-feed">
                            <div class="activity-item">
                                <div class="activity-avatar" style="background: linear-gradient(135deg, #10b981, #059669);">
                                    #1
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Order #1234 - John Doe</div>
                                    <div class="activity-description">iPhone 14 Pro + Accessories - $1,299.99</div>
                                    <div class="activity-time">Processing</div>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-avatar" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                                    #2
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Order #1233 - Sarah Smith</div>
                                    <div class="activity-description">MacBook Air + Case - $1,049.99</div>
                                    <div class="activity-time">Shipped</div>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-avatar" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                                    #3
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Order #1232 - Mike Johnson</div>
                                    <div class="activity-description">AirPods Pro + Wireless Charger - $349.99</div>
                                    <div class="activity-time">Delivered</div>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-avatar" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                                    #4
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Order #1231 - Emily Davis</div>
                                    <div class="activity-description">iPad Pro + Apple Pencil - $899.99</div>
                                    <div class="activity-time">Cancelled</div>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-avatar" style="background: linear-gradient(135deg, #06b6d4, #0891b2);">
                                    #5
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Order #1230 - David Wilson</div>
                                    <div class="activity-description">Apple Watch Series 9 - $399.99</div>
                                    <div class="activity-time">Completed</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Summary Cards -->
        <div class="grid">
            <div class="col-span-4">
                <div class="card">
                    <div class="card-header">
                        <h5>
                            <svg class="card-icon" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 0l-2 2a1 1 0 101.414 1.414L8 10.414l1.293 1.293a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Top Performing Products
                        </h5>
                    </div>
                    <div class="card-body">
                        <div style="space-y: 1rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(226, 232, 240, 0.3);">
                                <span style="font-weight: 500; color: #334155;">iPhone 14 Pro</span>
                                <span style="color: #059669; font-weight: 600;">$45,299</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(226, 232, 240, 0.3);">
                                <span style="font-weight: 500; color: #334155;">MacBook Air</span>
                                <span style="color: #059669; font-weight: 600;">$32,199</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(226, 232, 240, 0.3);">
                                <span style="font-weight: 500; color: #334155;">AirPods Pro</span>
                                <span style="color: #059669; font-weight: 600;">$18,799</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(226, 232, 240, 0.3);">
                                <span style="font-weight: 500; color: #334155;">iPad Pro</span>
                                <span style="color: #059669; font-weight: 600;">$15,449</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0;">
                                <span style="font-weight: 500; color: #334155;">Apple Watch</span>
                                <span style="color: #059669; font-weight: 600;">$12,399</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-4">
                <div class="card">
                    <div class="card-header">
                        <h5>
                            <svg class="card-icon" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"/>
                            </svg>
                            Top Customers
                        </h5>
                    </div>
                    <div class="card-body">
                        <div style="space-y: 1rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(226, 232, 240, 0.3);">
                                <div>
                                    <div style="font-weight: 500; color: #334155;">John Anderson</div>
                                    <div style="font-size: 0.875rem; color: #64748b;">15 orders</div>
                                </div>
                                <span style="color: #059669; font-weight: 600;">$8,299</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(226, 232, 240, 0.3);">
                                <div>
                                    <div style="font-weight: 500; color: #334155;">Sarah Williams</div>
                                    <div style="font-size: 0.875rem; color: #64748b;">12 orders</div>
                                </div>
                                <span style="color: #059669; font-weight: 600;">$6,899</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(226, 232, 240, 0.3);">
                                <div>
                                    <div style="font-weight: 500; color: #334155;">Michael Brown</div>
                                    <div style="font-size: 0.875rem; color: #64748b;">9 orders</div>
                                </div>
                                <span style="color: #059669; font-weight: 600;">$5,499</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(226, 232, 240, 0.3);">
                                <div>
                                    <div style="font-weight: 500; color: #334155;">Emma Davis</div>
                                    <div style="font-size: 0.875rem; color: #64748b;">8 orders</div>
                                </div>
                                <span style="color: #059669; font-weight: 600;">$4,799</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0;">
                                <div>
                                    <div style="font-weight: 500; color: #334155;">James Wilson</div>
                                    <div style="font-size: 0.875rem; color: #64748b;">7 orders</div>
                                </div>
                                <span style="color: #059669; font-weight: 600;">$3,999</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-4">
                <div class="card">
                    <div class="card-header">
                        <h5>
                            <svg class="card-icon" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 1.586l-4 4v12.828l4-4V1.586zM3.707 3.293A1 1 0 002 4v10a1 1 0 00.293.707L6 18.414V5.586L3.707 3.293zM17.707 5.293L14 1.586v12.828l2.293 2.293A1 1 0 0018 16V6a1 1 0 00-.293-.707z" clip-rule="evenodd"/>
                            </svg>
                            System Status
                        </h5>
                    </div>
                    <div class="card-body">
                        <div style="space-y: 1rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(226, 232, 240, 0.3);">
                                <span style="font-weight: 500; color: #334155;">Server Status</span>
                                <span style="color: #059669; font-weight: 600; padding: 0.25rem 0.75rem; background: rgba(5, 150, 105, 0.1); border-radius: 12px; font-size: 0.75rem;">Online</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(226, 232, 240, 0.3);">
                                <span style="font-weight: 500; color: #334155;">Database</span>
                                <span style="color: #059669; font-weight: 600; padding: 0.25rem 0.75rem; background: rgba(5, 150, 105, 0.1); border-radius: 12px; font-size: 0.75rem;">Connected</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(226, 232, 240, 0.3);">
                                <span style="font-weight: 500; color: #334155;">Payment Gateway</span>
                                <span style="color: #059669; font-weight: 600; padding: 0.25rem 0.75rem; background: rgba(5, 150, 105, 0.1); border-radius: 12px; font-size: 0.75rem;">Active</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(226, 232, 240, 0.3);">
                                <span style="font-weight: 500; color: #334155;">Email Service</span>
                                <span style="color: #f59e0b; font-weight: 600; padding: 0.25rem 0.75rem; background: rgba(245, 158, 11, 0.1); border-radius: 12px; font-size: 0.75rem;">Warning</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0;">
                                <span style="font-weight: 500; color: #334155;">API Status</span>
                                <span style="color: #059669; font-weight: 600; padding: 0.25rem 0.75rem; background: rgba(5, 150, 105, 0.1); border-radius: 12px; font-size: 0.75rem;">Operational</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Dashboard specific JavaScript
function refreshDashboard(event) {
    const btn = event.target.closest('.refresh-btn');
    btn.style.transform = 'scale(1.05) rotate(360deg)';

    // Simulate refresh with loading
    const cards = document.querySelectorAll('.metric-value');
    cards.forEach(card => {
        card.style.opacity = '0.6';
        setTimeout(() => {
            // Generate random values for demo
            const currentValue = card.textContent.trim();

            // Check if the value looks like currency ($ or comma)
            if (currentValue.includes('$') || currentValue.includes(',')) {
                const baseValue = parseInt(currentValue.replace(/[$,]/g, ''));
                const newValue = Math.floor(baseValue + (Math.random() - 0.5) * baseValue * 0.1);
                card.textContent = '$' + newValue.toLocaleString();
            } else {
                const baseValue = parseInt(currentValue);
                const newValue = Math.floor(baseValue + (Math.random() - 0.5) * baseValue * 0.2);
                card.textContent = newValue.toString();
            }

            card.style.opacity = '1';
        }, 800);
    });

    setTimeout(() => {
        btn.style.transform = '';
    }, 400);
}

// Auto-refresh dashboard every 5 minutes
setInterval(() => {
    if (document.querySelector('.dashboard-card')) {
        // When called from here, no event object is available, so create a dummy one
        const dummyEvent = {
            target: document.querySelector('.refresh-btn')
        };
        if(dummyEvent.target) {
            refreshDashboard(dummyEvent);
        }
    }
}, 300000);

// Initialize dashboard animations
document.addEventListener('DOMContentLoaded', function() {
    // Stagger animation for metric cards
    const metricCards = document.querySelectorAll('.metric-card');
    metricCards.forEach((card, index) => {
        card.style.animationDelay = (index * 0.1) + 's';
    });

    // Add hover effects to activity items
    const activityItems = document.querySelectorAll('.activity-item');
    activityItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
        });

        item.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
    });
});


  
    const ctx = document.getElementById('combinedChart').getContext('2d');

    const data = {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
      datasets: [
        {
          type: 'bar',
          label: 'Revenue (USD)',
          data: [12000, 15000, 10000, 20000, 18000, 22000],
          backgroundColor: 'rgba(54, 162, 235, 0.5)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
        },
        {
          type: 'line',
          label: 'Growth Trend',
          data: [5, 7, 4, 9, 8, 10],
          borderColor: 'rgba(255, 99, 132, 1)',
          backgroundColor: 'rgba(255, 99, 132, 0.2)',
          tension: 0.4,
          pointRadius: 4,
          pointBackgroundColor: 'rgba(255, 99, 132, 1)',
          yAxisID: 'y1'
        }
      ]
    };

    const options = {
      responsive: true,
      interaction: {
        mode: 'index',
        intersect: false
      },
      plugins: {
        legend: {
          position: 'top'
        },
        title: {
          display: true,
          text: 'Monthly Revenue & Growth'
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          title: {
            display: true,
            text: 'Revenue (USD)'
          }
        },
        y1: {
          position: 'right',
          grid: {
            drawOnChartArea: false
          },
          title: {
            display: true,
            text: 'Growth (%)'
          },
          beginAtZero: true
        }
      }
    };

    new Chart(ctx, {
      data,
      options
    });
  </script>


