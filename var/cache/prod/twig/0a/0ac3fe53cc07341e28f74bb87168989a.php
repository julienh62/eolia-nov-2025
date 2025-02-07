<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* admin/purchaseitem/show.html.twig */
class __TwigTemplate_ffb879ce59ca215867ddab8be5b25b03 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/purchaseitem/show.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Détails de la commande";
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "    <h1>Modifier la quantité de la commande </h1>
        <h2> places disponibles : ";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["stock"] ?? null), "html", null, true);
        yield "  </h2>
    <div class=\"onlydesktop\">
        <table class=\"tableau\">
            <thead class=\"tableau\">
                <tr>
                  
                    <th>Activité</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Total</th>
                    <th>Action</th>
                    <th>Action</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                
                    <td class=\"tableau\">";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "activityName", [], "any", false, false, false, 27), "html", null, true);
        yield "</td>
                    <td class=\"tableau\">";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "activityStart", [], "any", false, false, false, 28), "Y-m-d H:i"), "html", null, true);
        yield "
                    <br>
                    <td> ";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "activityEnd", [], "any", false, false, false, 30), "Y-m-d H:i"), "html", null, true);
        yield "</td>
                    <td class=\"tableau\">";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "purchase", [], "any", false, false, false, 31), "status", [], "any", false, false, false, 31), "html", null, true);
        yield "</td>
                    <td class=\"tableau\">";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "activityPrice", [], "any", false, false, false, 32)), "html", null, true);
        yield "</td>
                    <td class=\"tableau\">";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "quantity", [], "any", false, false, false, 33), "html", null, true);
        yield "</td>
                    <td class=\"tableau\">";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "total", [], "any", false, false, false, 34)), "html", null, true);
        yield "</td>
                    <td class=\"tableau\">
                        <a href=\"";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_payment", ["purchaseItemId" => CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "id", [], "any", false, false, false, 36)]), "html", null, true);
        yield "\">Ajouter un paiement</a>
                    </td>
                    <td class=\"tableau\">
                        <a href=\"";
        // line 39
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "id", [], "any", false, false, false, 39)]), "html", null, true);
        yield "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer cette commande?\">Supprimer la commande</a>
                    </td>
                   
               
                    <td class=\"tableau\">
                    <form id=\"quantity-form-";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "id", [], "any", false, false, false, 44), "html", null, true);
        yield "\" action=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("increase_purchase_item_quantity", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "id", [], "any", false, false, false, 44)]), "html", null, true);
        yield "\" method=\"post\" data-stock=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "stock", [], "any", false, false, false, 44), "html", null, true);
        yield "\">
                        <input type=\"number\" name=\"add_quantity\" id=\"add_quantity-";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "id", [], "any", false, false, false, 45), "html", null, true);
        yield "\" placeholder=\"+ -\" required>
                        <button type=\"submit\" id=\"modify-quantity-btn-";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "id", [], "any", false, false, false, 46), "html", null, true);
        yield "\">Modifier la quantité</button>
                        <p id=\"error-message-";
        // line 47
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "id", [], "any", false, false, false, 47), "html", null, true);
        yield "\" style=\"color: red; display: none;\">Stock insuffisant</p>
                    </form>

                    </td>
              </tr>

            </tbody>
        </table>
    </div>


    <div class=\"onlymobil\">
        <h3>Activité</h3>
        <p>";
        // line 60
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "activityName", [], "any", false, false, false, 60), "html", null, true);
        yield "</p>
    
        <h3>Statut</h3>
        <p>";
        // line 63
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "purchase", [], "any", false, false, false, 63), "status", [], "any", false, false, false, 63), "html", null, true);
        yield "</p>
    
        <h3>Prix</h3>
        <p>";
        // line 66
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "activityPrice", [], "any", false, false, false, 66)), "html", null, true);
        yield "</p>
    
        <h3>Total</h3>
             <p>";
        // line 69
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "total", [], "any", false, false, false, 69)), "html", null, true);
        yield "</p>
        
        <h3>Action</h3>
             <p>
                <a href=\"";
        // line 73
        yield "\">Ajouter un paiement</a>
             </p>

        <h3>Action</h3>
        <p>
            <a href=\"";
        // line 78
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "id", [], "any", false, false, false, 78)]), "html", null, true);
        yield "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer cette commande?\">Supprimer la commande</a>
        </p>
        
    </div>
 

 <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('quantity-form-";
        // line 86
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "id", [], "any", false, false, false, 86), "html", null, true);
        yield "');
        const addQuantityInput = document.getElementById('add_quantity-";
        // line 87
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "id", [], "any", false, false, false, 87), "html", null, true);
        yield "');
        const modifyQuantityBtn = document.getElementById('modify-quantity-btn-";
        // line 88
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "id", [], "any", false, false, false, 88), "html", null, true);
        yield "');
        const errorMessage = document.getElementById('error-message-";
        // line 89
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "id", [], "any", false, false, false, 89), "html", null, true);
        yield "');
        const stock = parseInt(form.getAttribute('data-stock'));

        addQuantityInput.addEventListener('input', function() {
            const addQuantity = parseInt(addQuantityInput.value);

            if (isNaN(addQuantity)  || addQuantity > stock) {
                modifyQuantityBtn.disabled = true;
                if (addQuantity > stock) {
                    errorMessage.style.display = 'block';
                } else {
                    errorMessage.style.display = 'none';
                }
            } else {
                modifyQuantityBtn.disabled = false;
                errorMessage.style.display =
                'none';
                       }
               });
            });
</script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/purchaseitem/show.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  227 => 89,  223 => 88,  219 => 87,  215 => 86,  204 => 78,  197 => 73,  190 => 69,  184 => 66,  178 => 63,  172 => 60,  156 => 47,  152 => 46,  148 => 45,  140 => 44,  132 => 39,  126 => 36,  121 => 34,  117 => 33,  113 => 32,  109 => 31,  105 => 30,  100 => 28,  96 => 27,  73 => 7,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/purchaseitem/show.html.twig", "/var/www/symfony/templates/admin/purchaseitem/show.html.twig");
    }
}
