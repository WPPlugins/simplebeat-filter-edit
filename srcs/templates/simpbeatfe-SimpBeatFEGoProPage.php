<?php
namespace SimpleBeatFilterEdit\templates;

use SimpleBeatFilterEdit\interfaces\SimpBeatFETempFile;

class SimpBeatFEGoProPage implements SimpBeatFETempFile
{

    public function print($data) :string
    {       
    $rap = '<div class="woopy-upgrade-page" style="max-width: 800px; margin: 0 auto; padding: 2em; font-family: sans-serif;">  
                <div id="subheader">
                    <h2 style="font-size: 1.5em; margin-top: 0;">🏆 Upgrade to <strong>Woopy Bulk Edit PRO</strong></h2>       
                    <ul>
                        <li style="font-size: 1.1em; color: #444;">
                            <i><strong>Need more power and flexibility</strong></i>? 
                        </li>
                        <li style="font-size: 1.1em; color: #444;">
                            Supercharge your productivity and unlock <i>time-saving features</i> designed for professional WooCommerce stores.
                        </li>
                    </ul>
                    <p style="margin-top: 2em;">
                        <a href="https://woopy.cyou/product/woopy-bulk-edit/" style="background: #007cba; color: #fff; padding: 0.8em 1.4em; border-radius: 4px; text-decoration: none; font-weight: bold;">🔓 Upgrade to PRO Now</a>
                    </p>
                </div>
                <hr style="margin: 2em 0;">
                <h2 style="font-size: 1.5em; margin-bottom: 0.5em;">🚀 PRO Features at a Glance:</h2>
                <ul style="list-style: none; padding: 0; line-height: 1.8;">
                    <li>✅ <strong>Advanced product filters</strong> — Filter by stock, product type, attributes, price, and more</li>
                    <li>✅ <strong>Saved edit templates</strong> — Create and reuse editing configurations</li>
                    <li>✅ <strong>Scheduled edits</strong> — Automate bulk changes on your schedule</li>
                    <li>✅ <strong>Stock & inventory control</strong> — Mass-edit stock status, quantity, backorders, or availability</li>
                    <li>✅ <strong>Support for all product types</strong> — Variable, grouped, virtual, downloadable</li>
                    <li>✅ <strong>Premium support & updates</strong> — Fast help and continuous improvements</li>
                </ul>
                <hr style="margin: 2em 0;">
                <h2 style="font-size: 1.5em; margin-bottom: 0.5em;">💡 Why Go PRO?</h2>
                <p style="color: #444; line-height: 1.6;margin-left:.8%;">
                    Managing a large product catalog in WooCommerce is time-consuming and error-prone.<br>
                    <strong>Woopy Bulk Edit PRO</strong> gives you full control with:
                </p>
                <ul style="list-style: disc; margin-left: 1.5em; line-height: 1.8;">
                    <li>⚡ <strong>Blazing-fast performance</strong> — Edit hundreds or thousands of products instantly with a single click</li>
                    <li>🧠 <strong>Intuitive interface</strong> — No learning curve. Simple and efficient</li>
                    <li>📈 <strong>Increased productivity</strong> — Save countless hours of manual work over time</li>
                    <li>🕒 <strong>Background processing</strong> — Keep working while bulk edits are applied in the background</li>
                </ul>
                <hr style="margin: 2em 0;">
                <h2 style="font-size: 1.5em; margin-bottom: 0.5em;">📝 Use Cases from PRO Users:</h2>
                <ul style="list-style: square; margin-left: 1.5em; line-height: 1.8;"> 
                    <li>📌 Schedule weekly or monthly stock updates for large product catalogs</li>
                    <li>📌 Apply seasonal discounts automatically by scheduling saved templates</li>
                    <li>📌 Temporarily set products on sale for a limited promotional period</li>
                    <li>📌 Mark products as “out of stock” when suppliers are unavailable</li>
                    <li>📌 Group products into custom collections by adding a unique tag</li>
                    <li>📌 Quickly update price ranges across entire categories</li>
                </ul>
                <hr style="margin: 2em 0;">
                <p style="font-size: 1.1em; margin-top: 2em;">
                <i>Want to explore all features, see pricing, and get started with Woopy Bulk Edit PRO? </i></p>
                <p><a href="https://woopy.cyou/woopy-bulk-edit/" target="_blank" style="color: #007cba; font-weight: bold;">
                    Visit our website to learn more
                </a>
                </p>            
            </div>';
        return $rap;
    }

}
