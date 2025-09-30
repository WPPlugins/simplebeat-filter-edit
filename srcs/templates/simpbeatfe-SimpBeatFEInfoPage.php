<?php
namespace SimpleBeatFilterEdit\templates;
 
use SimpleBeatFilterEdit\interfaces\SimpBeatFETempFile;
 

class SimpBeatFEInfoPage implements SimpBeatFETempFile
{
 
    public function print($data) :string
    {

        $orand_sample ='<p style="margin-top:15px;"><b>Examples of taxonomies filtering</b></p>
        <p>Sample products:</p>
                <ul>
                <li>Product_A with category: <i>Root</i></li>
                <li>Product_B with categories: <i>Root, History</i></li>
                <li>Product_C with categories: <i>Root, History, Housing</i></li>
                <li>Product_D with category: <i>History</i></li>
                <li>Product_F with categories: <i>History, Housing</i></li>
                </ul>

                <p>Filter by categories results:</p> 
                <ul>
                <li><i>Root</i> = products A, B and C</li>
                <li><i>Root</i> - strict mode = product A</li>
                <li><i>Root, History</i> - OR = all products</li>
                <li><i>Root, History</i> - OR / strict mode = products A and D</li>
                <li><i>Root, History</i> - AND = products B and C</li>
                <li><i>Root, History</i> - AND / Strict mode = product B</li>
                </ul>';

        $pap = '<div class="documentation">
            <h1>Plugin Documentation</h1>
                <p>Please read the full documentation before using this plugin to avoid unexpected behavior.</p>
                <p>The edit panel is divided into two main sections:</p>
            <ol>
                <li><strong>Filter Products</strong></li>
                <li><strong>Edit Parameters</strong></li>
            </ol>
                <p>Each section must have at least one value entered to proceed.</p> 
            <h2>1. Filter Products</h2>
            <h3>1.1 Select All Products</h3>
                <p>All published products will be included for editing.</p>
            <h3>1.2 Select Products by Taxonomies</h3>
                <p>Select one or more categories or tags to filter products.</p>
            <h4>1.2.1 OR / AND Operators</h4>
                <p>These options apply only when more than one taxonomy is selected.</p>
            <ul>
                <li><strong>AND</strong>: Selects products that belong to <em>all</em> selected taxonomies.</li>
                <li><strong>OR</strong>: Selects products that belong to <em>any</em> of the selected taxonomies.</li>
            </ul>
            <h4>1.2.2 Strict Mode</h4>
                <p>Enable <strong>Strict Mode</strong> to include only products that do not have any taxonomies other than the ones selected.<br>
                Only products matching <em>exactly</em> the selected taxonomies will be included in the edit.</p>';
            $pap .= $orand_sample 
            . '<h3>1.3 Add Products by ID</h3>
                <p>Manually select products by their IDs. Enter a list of IDs separated by commas<br>
                <strong>Note:</strong> These will be added to the result of the taxonomy-based query.</p>
            <h3>1.4 Exclude products by ID</h3>
                <p>Manually exclude products from the query. Enter a list of IDs separated by commas.</p>
            <h2>2. Define the Edit</h2>
            <h3>2.1 Add / Remove Taxonomies</h3>
                <p>Freely add or remove one or more taxonomies .</p>
            <h3>2.2 Set New Price</h3>
                <p>Replace the current price with a new value.</p>
            <h3>2.3 Modify Price</h3>
                <p>Change the price relative to the current one:</p>
            <ul>
            <li>Enter <em>Modify Price</em> value</li>
                <li>Choose to <strong>increase (+)</strong> or <strong>decrease (-)</strong>.</li>
                <li>Select if the change is by <strong>percentage (%)</strong> or <strong>fixed amount (num)</strong>.</li>
                <li>If the resulting prices after editing are negative, the changes will not be applied.</li>
            </ul>
            <h3>2.4 Set ON SALE Price</h3>
                <p>This will create a new ON SALE price or edit the existing ones.</p>
                <p>Edit the ON SALE price in one of the following ways:</p>
                <h4>2.4.1 Fixed ON SALE price.</h4>
                <p>Enter ON SALE price</p>
                <h4>2.4.2 Decrease from the regular price</h4>            
                <ul>
                    <li>Enter a value for this ON SALE price edit.</li>
                    <li><strong>num</strong>: A fixed amount to be discounted from the regular price.</li>
                    <li><strong>%</strong>: A percentage to be discounted from the regular price.</li>
                </ul>
            <h3>2.5 Ignore the ON SALE price</h3>
                <p>If the product has an ON SALE price set, it will remain unchanged when editing the regular price.</p>
                <h3>2.6 Unset the ON SALE price </h3>
                <p>The ON SALE price and status will be removed from the products.</p>
                <hr/><br/>
                <p>⚠️ Note: This plugin does <strong>not provide</strong> any feature to <strong>undo</strong> edits.</p>
                <p>To revert a change, you will need to perform another edit on the products. However, it might not always be possible to apply the same filters when performing the edit.</p>
                <p>i.e. If you filter products by a specific taxonomy and then remove that taxonomy during the edit, you won’t be able to filter those products in the same way again</p>
               
                <p>⚠️This plugin does not support variable products. If a variable product is included in the query list, it will be skipped during the editing process</p>
                <p>⚠️For security reasons, a limit of 3000 products has been set for bulk editing. Contact us or upgrade to the premium version if you need to extend this limit</p>

                </div>';
                       
            return $pap;
    }
}

