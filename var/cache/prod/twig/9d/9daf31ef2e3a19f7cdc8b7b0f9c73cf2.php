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

/* admin/staffplanning/staffplanningshow.html.twig */
class __TwigTemplate_e92dcbd17c4560d32f79469f65d66e55 extends Template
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
            'javascripts' => [$this, 'block_javascripts'],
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
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/staffplanning/staffplanningshow.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Calendarstaffplanning";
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
        yield "
";
        // line 7
        if (($context["Activity"] ?? null)) {
            yield "  
 
    <h1> Détail de la séances ";
            // line 9
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "title", [], "any", false, false, false, 9), "html", null, true);
            yield " </h1>
   <h2>Date: ";
            // line 10
            yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "start", [], "any", false, false, false, 10)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "start", [], "any", false, false, false, 10), "Y-m-d H:i:s"), "html", null, true)) : (""));
            yield "</h2>
    <div class =\"show-detail\">
    <img class=\"imgsite\" src=\"";
            // line 12
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "picture", [], "any", false, false, false, 12), "html", null, true);
            yield "\" alt=\"Image de ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "title", [], "any", false, false, false, 12), "html", null, true);
            yield "\">
    <h2> <a href=\"";
            // line 13
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_list_user_purchase", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "id", [], "any", false, false, false, 13)]), "html", null, true);
            yield "\">Liste des utilisateurs à imprimer </a></h2>

    </div>

    </tr>
    <table class=\"table\">
        <tbody>


     


    
         ";
            // line 30
            yield "        

        <tr>
            <th>Nom du client</th>
            <th>Quantité commandée</th>
          <!--  <th>numero commande client</th>-->
            <th>Id client</th>
            <th>supprimer commande client</th>
        </tr>
                ";
            // line 39
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["clientTotals"] ?? null));
            foreach ($context['_seq'] as $context["clientName"] => $context["totals"]) {
                // line 40
                yield "                    <tr>
                        <td>";
                // line 41
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["clientName"], "html", null, true);
                yield "</td>
                        <td>";
                // line 42
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["totals"], "totalQuantity", [], "any", false, false, false, 42), "html", null, true);
                yield "</td>
                     <!--   <td>";
                // line 43
                yield "</td> -->
                        <td>";
                // line 44
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["totals"], "userId", [], "any", false, false, false, 44), "html", null, true);
                yield "</td>
                       <td><a href=\"";
                // line 45
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_delete_user_purchase", ["id" => ($context["id"] ?? null), "userId" => CoreExtension::getAttribute($this->env, $this->source, $context["totals"], "userId", [], "any", false, false, false, 45)]), "html", null, true);
                yield "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer la commande de cet utilisateur?\">Supprimer </a></td>
                      <td><a href=\"";
                // line 46
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("all_userid_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["totals"], "userId", [], "any", false, false, false, 46)]), "html", null, true);
                yield "\"> ouvrir la commande </a></td>
                    </tr>


                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['clientName'], $context['totals'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 51
            yield "



<hr>
           <tr>
            <th>Total </th>
          <td>  ";
            // line 58
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sommequantitecommande"] ?? null), "html", null, true);
            yield " </td>
          </tr>
  <tr>
            <th>Quantité-restante</th>
            <td>";
            // line 62
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "stock", [], "any", false, false, false, 62), "html", null, true);
            yield "</td>
        </tr>
       
        <tr>
            <th>Titre</th>
            <td>";
            // line 67
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "title", [], "any", false, false, false, 67), "html", null, true);
            yield "</td>
        </tr>

        <tr>
            <th>Date de début</th>
            <td>";
            // line 72
            yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "start", [], "any", false, false, false, 72)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "start", [], "any", false, false, false, 72), "Y-m-d H:i:s"), "html", null, true)) : (""));
            yield "</td>
        </tr>
        <tr>
            <th>Date de fin</th>
            <td>";
            // line 76
            yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "end", [], "any", false, false, false, 76)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "end", [], "any", false, false, false, 76), "Y-m-d H:i:s"), "html", null, true)) : (""));
            yield "</td>
        </tr>
        <tr>
            <th>Prix</th>
            <td>";
            // line 80
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "price", [], "any", false, false, false, 80)), "html", null, true);
            yield "</td>
        </tr>

        <tr>
            <th>Id activité</th>
            <td>";
            // line 85
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "id", [], "any", false, false, false, 85), "html", null, true);
            yield "</td>
        </tr>
   


        </tbody>
    </table>

   


    <div class=\"action\">
 

                <a href=\"";
            // line 99
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_add_user", ["id" => ($context["id"] ?? null)]), "html", null, true);
            yield "\">Ajouter un utilisateur</a>

    </div>

";
        }
        // line 104
        yield "   <h1> Détail de la séance ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "title", [], "any", false, false, false, 104), "html", null, true);
        yield " </h1>
     <h2>Date: ";
        // line 105
        yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "start", [], "any", false, false, false, 105)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "start", [], "any", false, false, false, 105), "Y-m-d H:i:s"), "html", null, true)) : (""));
        yield "</h2>
      <h2>Date: ";
        // line 106
        yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "end", [], "any", false, false, false, 106)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "end", [], "any", false, false, false, 106), "Y-m-d H:i:s"), "html", null, true)) : (""));
        yield "</h2>
       ";
        // line 107
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "staffs", [], "any", false, false, false, 107));
        foreach ($context['_seq'] as $context["_key"] => $context["staff"]) {
            // line 108
            yield "        <h1> Staff:  ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["staff"], "fullName", [], "any", false, false, false, 108), "html", null, true);
            yield " </h1>

      ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['staff'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 111
        yield "

     <div class=\"action\">
 

              

                <a href=\"";
        // line 118
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_main_calendar");
        yield "\">Retour au calendrier</a>

                <a href=\"";
        // line 120
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_staffplanning_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "id", [], "any", false, false, false, 120)]), "html", null, true);
        yield "\">modifier</a>
                ";
        // line 121
        yield Twig\Extension\CoreExtension::include($this->env, $context, "admin/calendar/_delete_form.html.twig");
        yield "
    </div>  
       
";
        yield from [];
    }

    // line 126
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 127
        yield "<script>
    // Sélectionnez tous les éléments avec l'attribut data-confirm
    const confirmButtons = document.querySelectorAll('[data-confirm]');

    // Attachez un gestionnaire d'événements clic à chaque bouton
    confirmButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            const confirmationMessage = this.getAttribute('data-confirm');
            if (!window.confirm(confirmationMessage)) {
                e.preventDefault(); // Annule le clic si l'utilisateur n'a pas confirmé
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
        return "admin/staffplanning/staffplanningshow.html.twig";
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
        return array (  298 => 127,  291 => 126,  282 => 121,  278 => 120,  273 => 118,  264 => 111,  254 => 108,  250 => 107,  246 => 106,  242 => 105,  237 => 104,  229 => 99,  212 => 85,  204 => 80,  197 => 76,  190 => 72,  182 => 67,  174 => 62,  167 => 58,  158 => 51,  147 => 46,  143 => 45,  139 => 44,  136 => 43,  132 => 42,  128 => 41,  125 => 40,  121 => 39,  110 => 30,  94 => 13,  88 => 12,  83 => 10,  79 => 9,  74 => 7,  71 => 6,  64 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/staffplanning/staffplanningshow.html.twig", "/var/www/symfony/templates/admin/staffplanning/staffplanningshow.html.twig");
    }
}
