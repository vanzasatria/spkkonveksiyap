import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import { createIcons, icons } from 'lucide';

window.Alpine = Alpine;
window.Chart = Chart;

Alpine.start();

// Initialize Lucide icons after DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });
});

// AHP Matrix Calculator
window.AhpMatrix = function() {
    return {
        n: 5,
        criteria: ['C1 Harga', 'C2 Kualitas', 'C3 Pengiriman', 'C4 Stok', 'C5 Pelayanan'],
        matrix: [],
        normalized: [],
        weights: [],
        lambdaMax: 0,
        ci: 0,
        ri: 1.12,
        cr: 0,
        isConsistent: false,
        
        init() {
            // Initialize with identity matrix
            for (let i = 0; i < this.n; i++) {
                this.matrix[i] = [];
                for (let j = 0; j < this.n; j++) {
                    this.matrix[i][j] = 1;
                }
            }
        },
        
        getCell(i, j) {
            return this.matrix[i][j];
        },
        
        setCell(i, j, val) {
            const v = parseFloat(val) || 1;
            this.matrix[i][j] = v;
            if (i !== j) {
                this.matrix[j][i] = Math.round((1 / v) * 10000) / 10000;
            }
        },
        
        calculate() {
            const n = this.n;
            // Column sums
            let colSums = Array(n).fill(0);
            for (let j = 0; j < n; j++) {
                for (let i = 0; i < n; i++) {
                    colSums[j] += this.matrix[i][j];
                }
            }
            // Normalize
            this.normalized = [];
            for (let i = 0; i < n; i++) {
                this.normalized[i] = [];
                for (let j = 0; j < n; j++) {
                    this.normalized[i][j] = Math.round((this.matrix[i][j] / colSums[j]) * 10000) / 10000;
                }
            }
            // Weights (row averages)
            this.weights = [];
            for (let i = 0; i < n; i++) {
                let sum = 0;
                for (let j = 0; j < n; j++) sum += this.normalized[i][j];
                this.weights[i] = Math.round((sum / n) * 10000) / 10000;
            }
            // Lambda max
            let lambdaSum = 0;
            for (let i = 0; i < n; i++) {
                let weightedSum = 0;
                for (let j = 0; j < n; j++) {
                    weightedSum += this.matrix[i][j] * this.weights[j];
                }
                lambdaSum += weightedSum / this.weights[i];
            }
            this.lambdaMax = Math.round((lambdaSum / n) * 10000) / 10000;
            this.ci = Math.round(((this.lambdaMax - n) / (n - 1)) * 10000) / 10000;
            this.cr = Math.round((this.ci / this.ri) * 10000) / 10000;
            this.isConsistent = this.cr <= 0.1;
        },
        
        formatNum(v) {
            return parseFloat(v).toFixed(4).replace('.', ',');
        },
        
        weightPercent(i) {
            return Math.round(this.weights[i] * 100);
        }
    };
};

// What-If Simulation
window.WhatIfSim = function(initialWeights, suppliers, originalRankings) {
    return {
        weights: [...initialWeights],
        result: null,
        
        totalWeight() {
            return this.weights.reduce((a, b) => a + b, 0);
        },
        
        adjust(idx, delta) {
            const newVal = this.weights[idx] + delta;
            if (newVal < 0 || newVal > 100) return;
            const other = this.totalWeight() - this.weights[idx];
            if (other + newVal > 100 || newVal < 0) return;
            this.weights[idx] = newVal;
        },
        
        reset(originals) {
            this.weights = [...originals];
        },
        
        applyScenario(scenario) {
            if (scenario === 'harga') this.weights = [60, 10, 10, 10, 10];
            if (scenario === 'kualitas') this.weights = [10, 50, 20, 10, 10];
            if (scenario === 'mendesak') this.weights = [20, 10, 35, 25, 10];
        }
    };
};
