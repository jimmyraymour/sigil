<?php
/* Shared workspace adapter. API metadata and studio DOM contracts are unchanged. */
declare(strict_types=1);
namespace Sigil\Web;
use Sigil\App;
use Sigil\Util\BasePath;
final class Layout
{
    /** @param array{title:string,nav:string,body:string,css?:string} $page */
    public static function render(App $app, array $page): void
    {
        require_once dirname(__DIR__,3).'/shared/inc/layout.php';
        $webKey = (string) ($app->config()['app']['web_api_key'] ?? '');
        $base = BasePath::get();
        $head = '<meta name="base-path" content="'.htmlspecialchars($base,ENT_QUOTES).'">';
        if ($webKey !== '') $head .= '<meta name="api-key" content="'.htmlspecialchars($webKey,ENT_QUOTES).'">';
        $nav = [];
        foreach (['studio'=>['/','Studio'], 'library'=>['/library','Library'], 'settings'=>['/settings','Settings']] as $key=>[$url,$label]) {
            $nav[] = ['label'=>$label,'href'=>BasePath::url($url),'active'=>$page['nav']===$key];
        }
        \raymour_layout_open([
            'design'=>'workspace','body_class'=>'workspace-creative',
            'html_title'=>$page['title'].' · Sigil','title'=>$page['nav']==='studio'?'Identity studio':$page['title'],
            'description'=>'A thoughtful brief, distinct concepts, and a visual direction to develop.',
            'app_slug'=>'sigil','base_url'=>BasePath::url('/'),'nav_items'=>$nav,
            'head_html'=>$head,'user'=>\Bifrost::user(),'logout_action'=>\raymour_hub_url('logout'),
        ]);
        if ($webKey === '') echo '<div class="banner banner-warn">The studio connection is not configured yet. Your administrator can enable it in the workspace configuration.</div>';
        echo $page['body'];
        \raymour_layout_close();
    }
}
