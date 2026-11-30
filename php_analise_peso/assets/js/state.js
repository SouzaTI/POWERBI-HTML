export const state = {
    data: [],
    loaded: false,
    datasets: {},
    meta: null,
    busy: false,
    custom: false,
    dateUniverse: [],
    selectedDates: new Set(),
    treeOpen: new Set(),
    treeNodes: new Map(),
    dateByBasis: {},
    expanded: new Set()
};

export const labels = {
    total: 'Total vendido válido',
    dig: 'Digitado · pendente',
    proc: 'Processado · pendente',
    fat: 'Faturado · efetivado',
    pend: 'Em aberto'
};

export const colors = { total: '#66a5ff', dig: '#efbd52', proc: '#f58d55', fat: '#53d69b' };
export const monthNames = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
export const fullMonthNames = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
export const compareMetrics = [['p', 'Peso total (kg)'], ['rs', 'Valor médio por kg (R$/kg)'], ['kg', 'Peso médio por pedido (kg)'], ['v', 'Valor total (R$)'], ['n', 'Quantidade de pedidos']];
export const yearPalette = ['#66a5ff', '#53d69b', '#efbd52', '#b696f3', '#f58d55', '#4bc8d7', '#e58dba', '#b3cc73'];
